<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facilities（施設基本情報）テーブルをあつかう Table クラスです。
 * 施設の検索・絞り込み、評価の集計、検索結果カード・地図ピン用の整形、入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use App\Model\Entity\Facility;
use App\Model\Facility\FacilityDistance;
use App\Model\Facility\FacilityHours;
use App\View\BarrierFree;
use App\View\FacilityLocation;
use App\View\FacilityStatuses;
use App\View\MapRange;
use Cake\Database\Expression\IdentifierExpression;
use Cake\Database\Expression\QueryExpression;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use DateTimeImmutable;
use DateTimeInterface;

/**
 * Facilities Model
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilitiesTable extends Table
{
    use LocatorAwareTrait;

    /**
     * 検索結果に出す施設の状態。
     *
     * ※ status の値は実装の過程で揺れがあるため、公開相当として published/public、
     *   休業中として closed を許可する。draft/private は検索結果に出さない。
     *
     * @var list<string>
     */
    public const SEARCH_STATUSES = ['published', 'public', 'closed'];

    /**
     * 検索で許可する並び順。
     *
     * - recommended：更新日が新しい順
     * - newest：登録日が新しい順
     * - rating：専門家評価と一般口コミの公開評価の平均を合算した順
     * - relevance：キーワードとの一致位置（施設名 > 概要 > その他）の順
     *
     * @var list<string>
     */
    public const SEARCH_SORTS = ['recommended', 'newest', 'rating', 'relevance'];

    /**
     * 評価の集計対象にするステータス。
     */
    public const RATING_STATUS = 'published';

    /**
     * 祝日を表す曜日番号（facility_opening_hours.day_of_week）。
     */
    public const HOLIDAY_DAY_OF_WEEK = 7;

    /**
     * カードに出す対応条件の最大件数。
     */
    public const CARD_CONDITION_LIMIT = 3;

    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('facilities');
        $this->setDisplayField('facility_name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('FacilityCategories', [
            'foreignKey' => 'facility_category_id',
            'joinType' => 'INNER',
        ]);
        $this->hasOne('FacilityAccessibilities', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasOne('FacilityLocations', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasOne('FacilityPetConditions', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasMany('ExpertEvaluations', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasMany('FacilityConditionTags', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasMany('FacilityDogSizes', [
            'foreignKey' => 'facility_id',
        ]);
        $this->belongsToMany('ConditionTags', [
            'foreignKey' => 'facility_id',
            'targetForeignKey' => 'condition_tag_id',
            'joinTable' => 'facility_condition_tags',
        ]);
        $this->belongsToMany('DogSizes', [
            'foreignKey' => 'facility_id',
            'targetForeignKey' => 'dog_size_id',
            'joinTable' => 'facility_dog_sizes',
        ]);
        $this->hasMany('FacilityManagers', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasMany('FacilityOpeningHours', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasMany('FacilityPhotos', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasMany('FacilitySpecialHours', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasMany('Favorites', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasMany('Reviews', [
            'foreignKey' => 'facility_id',
        ]);
    }

    /**
     * 施設検索の土台となる Finder。
     *
     * D チームの Controller から、確定済みの検索条件を受け取って使う想定です。
     * 条件名・値の最終決定は docs/search-interface.md の確認待ちなので、
     * ここでは部品が参照している名前（q/prefecture/categories/sizes/conditions/access/
     * openNow/favorites/sort）を受け取れるようにしています。
     *
     * 絞り込みは EXISTS 副問合せで行うため、複数条件を組み合わせても行が重複しません。
     *
     * @param \Cake\ORM\Query\SelectQuery<\App\Model\Entity\Facility> $query Query.
     * @param array<string, mixed> $filters 検索条件。
     * @param array<string, mixed> $context 利用者情報・現在日時など（openNow / favorites 判定用）。
     * @return \Cake\ORM\Query\SelectQuery<\App\Model\Entity\Facility>
     */
    public function findSearch(SelectQuery $query, array $filters = [], array $context = []): SelectQuery
    {
        $filters = $this->normalizeSearchFilters($filters);

        $query = $query
            ->where(['Facilities.status IN' => self::SEARCH_STATUSES])
            ->contain([
                'FacilityCategories',
                'FacilityLocations',
                'FacilityAccessibilities',
                'FacilityPetConditions',
                'FacilityPhotos',
                'FacilityOpeningHours',
                'FacilitySpecialHours',
                'FacilityConditionTags' => ['ConditionTags'],
                'FacilityDogSizes' => ['DogSizes'],
            ]);

        if ($filters['q'] !== null) {
            $keyword = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $filters['q']) . '%';
            $query->leftJoinWith('FacilityLocations');
            $synonymCodes = $this->expandSynonymCodes($filters['q']);
            $query->where(function (QueryExpression $exp) use ($query, $keyword, $synonymCodes): QueryExpression {
                return $exp->or(function (QueryExpression $or) use ($query, $keyword, $synonymCodes): QueryExpression {
                    $or
                        ->like('Facilities.facility_name', $keyword)
                        ->like('Facilities.description', $keyword)
                        ->like('FacilityLocations.prefecture', $keyword)
                        ->like('FacilityLocations.city', $keyword)
                        ->like('FacilityLocations.address_detail', $keyword)
                        ->like('FacilityLocations.station_name', $keyword);
                    if ($synonymCodes !== []) {
                        $or->in('Facilities.facility_code', $synonymCodes);
                        $or->add(
                            $this->existsJoin(
                                $query,
                                'fct_syn',
                                'facility_condition_tags',
                                'ct_syn',
                                'condition_tags',
                                ['ct_syn.code IN' => $synonymCodes],
                            ),
                        );
                        $or->add(
                            $this->existsJoin(
                                $query,
                                'fds_syn',
                                'facility_dog_sizes',
                                'ds_syn',
                                'dog_sizes',
                                ['ds_syn.size_code IN' => $synonymCodes],
                                'dog_size_id',
                            ),
                        );
                    }

                    return $or;
                });
            });
        }

        if ($filters['prefecture'] !== null) {
            $prefectures = $this->prefectureValues($filters['prefecture']);
            $query->where(
                $this->existsRow($query, 'loc', 'facility_locations', ['loc.prefecture IN' => $prefectures]),
            );
        }

        if ($filters['categories'] !== []) {
            $categoryIds = $this->integerValues($filters['categories']);
            $categoryNames = $this->stringValues($filters['categories']);
            if ($categoryIds !== [] || $categoryNames !== []) {
                $query->leftJoinWith('FacilityCategories');
                $query->where(function (QueryExpression $exp) use ($categoryIds, $categoryNames): QueryExpression {
                    return $exp->or(function (QueryExpression $or) use ($categoryIds, $categoryNames): QueryExpression {
                        if ($categoryIds !== []) {
                            $or->in('Facilities.facility_category_id', $categoryIds);
                        }
                        if ($categoryNames !== []) {
                            $or->in('FacilityCategories.name', $categoryNames);
                        }

                        return $or;
                    });
                });
            }
        }

        if ($filters['sizes'] !== []) {
            $sizeCodes = $this->stringValues($filters['sizes']);
            $sizeIds = $this->integerValues($filters['sizes']);
            $conditions = ['fds.is_allowed' => true];
            $orConditions = [];
            if ($sizeCodes !== []) {
                $orConditions['ds.size_code IN'] = $sizeCodes;
            }
            if ($sizeIds !== []) {
                $orConditions['ds.id IN'] = $sizeIds;
            }
            if ($orConditions !== []) {
                $conditions['OR'] = $orConditions;
            }
            $query->where(
                $this->existsJoin($query, 'fds', 'facility_dog_sizes', 'ds', 'dog_sizes', $conditions, 'dog_size_id'),
            );
        }

        if ($filters['conditions'] !== []) {
            $codes = $this->stringValues($filters['conditions']);
            $ids = $this->integerValues($filters['conditions']);
            $orConditions = [];
            if ($codes !== []) {
                $orConditions['ct.code IN'] = $codes;
                $orConditions['ct.name IN'] = $codes;
            }
            if ($ids !== []) {
                $orConditions['ct.id IN'] = $ids;
            }
            $query->where(
                $this->existsJoin(
                    $query,
                    'fct',
                    'facility_condition_tags',
                    'ct',
                    'condition_tags',
                    ['OR' => $orConditions],
                ),
            );
        }

        if ($filters['access'] !== []) {
            $access = $this->stringValues($filters['access']);
            $map = [
                'toilet' => 'fa.wheelchair_toilet',
                'elevator' => 'fa.elevator',
                'assistance_dog' => 'fa.assistance_dog_info',
            ];
            $conditions = [];
            foreach ($map as $key => $field) {
                if (in_array($key, $access, true)) {
                    $conditions[$field] = BarrierFree::YES;
                }
            }
            if ($conditions !== []) {
                $query->where($this->existsRow($query, 'fa', 'facility_accessibilities', $conditions));
            }
        }

        if ($filters['openNow']) {
            $this->applyOpenNowFilter($query, $context);
        }

        if ($filters['favorites']) {
            $userId = $context['userId'] ?? null;
            $visitorKey = $context['visitorKey'] ?? null;
            $conditions = ['fav.facility_id' => new IdentifierExpression('Facilities.id')];
            $orConditions = [];
            if (is_numeric($userId)) {
                $orConditions['fav.user_id'] = (int)$userId;
            }
            if (is_string($visitorKey) && $visitorKey !== '') {
                $orConditions['fav.visitor_key'] = $visitorKey;
            }
            if ($orConditions === []) {
                // 利用者が分からないときは、お気に入り 0 件として扱う。
                $query->where(['Facilities.id IS' => null]);
            } else {
                $conditions['OR'] = $orConditions;
                $query->where($this->existsRow($query, 'fav', 'favorites', $conditions, false));
            }
        }

        return $this->applySearchSort($query, $filters['sort'], $filters['q']);
    }

    /**
     * 条件に合う施設の件数を返す。
     *
     * @param array<string, mixed> $filters 検索条件。
     * @param array<string, mixed> $context 利用者情報・現在日時など。
     * @return int
     */
    public function countSearch(array $filters = [], array $context = []): int
    {
        return $this->find('search', filters: $filters, context: $context)->count();
    }

    /**
     * 検索条件を正規化する。
     *
     * @param array<string, mixed> $filters 検索条件。
     * @return array{
     *   q: string|null,
     *   prefecture: string|null,
     *   categories: list<string>,
     *   sizes: list<string>,
     *   conditions: list<string>,
     *   access: list<string>,
     *   openNow: bool,
     *   favorites: bool,
     *   sort: string,
     *   page: int,
     *   lat: float|null,
     *   lng: float|null,
     *   range: int|null
     * }
     */
    public function normalizeSearchFilters(array $filters): array
    {
        $q = $filters['q'] ?? null;
        $q = is_string($q) ? trim($q) : null;
        if ($q === '') {
            $q = null;
        }

        $prefecture = $filters['prefecture'] ?? null;
        $prefecture = is_scalar($prefecture) ? trim((string)$prefecture) : null;
        if ($prefecture === '') {
            $prefecture = null;
        }

        $sort = $filters['sort'] ?? 'recommended';
        $sort = is_string($sort) && in_array($sort, self::SEARCH_SORTS, true) ? $sort : 'recommended';

        $page = $filters['page'] ?? 1;
        $page = is_numeric($page) ? (int)$page : 1;
        if ($page < 1) {
            $page = 1;
        }

        $lat = FacilityLocation::toNumber($filters['lat'] ?? null);
        $lng = FacilityLocation::toNumber($filters['lng'] ?? null);
        if (!FacilityLocation::isValidPosition($lat, $lng)) {
            $lat = null;
            $lng = null;
        }

        $rangeRaw = $filters['range'] ?? null;
        $range = is_int($rangeRaw)
            ? $rangeRaw
            : (is_string($rangeRaw) && preg_match('/\A\d{1,3}\z/', $rangeRaw) === 1 ? (int)$rangeRaw : null);
        if ($range !== null && !in_array($range, MapRange::VALUES, true)) {
            $range = $lat !== null && $lng !== null ? MapRange::DEFAULT : null;
        } elseif ($range === null && $lat !== null && $lng !== null) {
            $range = MapRange::DEFAULT;
        }

        return [
            'q' => $q,
            'prefecture' => $prefecture,
            'categories' => $this->stringValues($filters['categories'] ?? []),
            'sizes' => $this->stringValues($filters['sizes'] ?? []),
            'conditions' => $this->stringValues($filters['conditions'] ?? []),
            'access' => $this->stringValues($filters['access'] ?? []),
            'openNow' => $this->isEnabled($filters['openNow'] ?? null),
            'favorites' => $this->isEnabled($filters['favorites'] ?? null),
            'sort' => $sort,
            'page' => $page,
            'lat' => $lat,
            'lng' => $lng,
            'range' => $range,
        ];
    }

    /**
     * 検索条件チップ用の選択肢を返す。
     *
     * Controller から $options として View に渡す想定です。
     *
     * @return array<string, array<string, string>>
     */
    public function getSearchOptions(): array
    {
        /** @var array<string, array<string, string>> $options */
        $options = [
            'prefecture' => FacilityLocation::PREFECTURES,
            'categories' => [],
            'sizes' => [],
            'conditions' => [],
            'access' => BarrierFree::ITEMS,
        ];

        $facilityCategories = $this->fetchTable('FacilityCategories');
        assert($facilityCategories instanceof FacilityCategoriesTable);
        $categories = $facilityCategories->find()
            ->select(['id', 'name'])
            ->orderByAsc('display_order')
            ->orderByAsc('id')
            ->all();
        foreach ($categories as $category) {
            $id = $category->get('id');
            $name = $category->get('name');
            if (is_scalar($id) && is_string($name) && $name !== '') {
                $key = (string)$id;
                $options['categories'][$key] = $name;
            }
        }

        $dogSizes = $this->fetchTable('DogSizes');
        assert($dogSizes instanceof DogSizesTable);
        $sizes = $dogSizes->find()
            ->select(['size_code', 'name'])
            ->orderByAsc('display_order')
            ->orderByAsc('id')
            ->all();
        foreach ($sizes as $size) {
            $code = $size->get('size_code');
            $name = $size->get('name');
            if (is_string($code) && $code !== '' && is_string($name) && $name !== '') {
                $options['sizes'][$code] = $name;
            }
        }

        $conditionTags = $this->fetchTable('ConditionTags');
        assert($conditionTags instanceof ConditionTagsTable);
        $tags = $conditionTags->find()
            ->select(['code', 'name'])
            ->where(['is_active' => true])
            ->orderByAsc('display_order')
            ->orderByAsc('id')
            ->all();
        foreach ($tags as $tag) {
            $code = $tag->get('code');
            $name = $tag->get('name');
            if (is_string($code) && $code !== '' && is_string($name) && $name !== '') {
                $options['conditions'][$code] = $name;
            }
        }

        return $options;
    }

    /**
     * 施設 1 件分の評価を集計する（施設詳細画面用）。
     *
     * 一般口コミ（reviews.rating）と専門家評価（5 観点の平均）を、
     * それぞれ status = published だけを対象に集計する。
     *
     * @param string|int $facilityId 施設 ID。
     * @return array{
     *   expertRating: float|null,
     *   generalRating: float|null,
     *   reviewCount: int,
     *   expertCount: int,
     *   viewpoints: array<string, float|null>
     * }
     */
    public function getRatingSummary(int|string $facilityId): array
    {
        $summaries = $this->getRatingSummaries([$facilityId]);

        return $summaries[(int)$facilityId] ?? [
            'expertRating' => null,
            'generalRating' => null,
            'reviewCount' => 0,
            'expertCount' => 0,
            'viewpoints' => [
                'safety' => null,
                'comfort' => null,
                'cleanliness' => null,
                'equipment' => null,
                'service' => null,
            ],
        ];
    }

    /**
     * 複数の施設の評価を 1 回の問合せごとにまとめて集計する（N+1 対策）。
     *
     * @param array<int|string> $facilityIds 施設 ID の一覧。
     * @return array<int, array{
     *   expertRating: float|null,
     *   generalRating: float|null,
     *   reviewCount: int,
     *   expertCount: int,
     *   viewpoints: array<string, float|null>
     * }>
     */
    public function getRatingSummaries(array $facilityIds): array
    {
        $ids = $this->integerValues($facilityIds);
        if ($ids === []) {
            return [];
        }

        $result = [];
        foreach ($ids as $id) {
            $result[$id] = [
                'expertRating' => null,
                'generalRating' => null,
                'reviewCount' => 0,
                'expertCount' => 0,
                'viewpoints' => [
                    'safety' => null,
                    'comfort' => null,
                    'cleanliness' => null,
                    'equipment' => null,
                    'service' => null,
                ],
            ];
        }

        $reviewsTable = $this->fetchTable('Reviews');
        assert($reviewsTable instanceof ReviewsTable);
        $reviewQuery = $reviewsTable->find();
        $reviewRows = $reviewQuery
            ->select([
                'facility_id',
                'total' => $reviewQuery->expr()->add('COUNT(*)'),
                'average' => $reviewQuery->expr()->add('AVG(rating)'),
            ])
            ->where(['facility_id IN' => $ids, 'status' => self::RATING_STATUS])
            ->groupBy(['facility_id'])
            ->all();
        foreach ($reviewRows as $row) {
            $id = (int)$row->get('facility_id');
            if (!isset($result[$id])) {
                continue;
            }
            $average = $row->get('average');
            $result[$id]['reviewCount'] = (int)$row->get('total');
            $result[$id]['generalRating'] = is_numeric($average) ? round((float)$average, 2) : null;
        }

        $expertTable = $this->fetchTable('ExpertEvaluations');
        assert($expertTable instanceof ExpertEvaluationsTable);
        $expertQuery = $expertTable->find();
        $fields = ['rating_safety', 'rating_comfort', 'rating_cleanliness', 'rating_equipment', 'rating_service'];
        $select = ['facility_id', 'total' => $expertQuery->expr()->add('COUNT(*)')];
        foreach ($fields as $field) {
            $select[$field] = $expertQuery->expr()->add('AVG(' . $field . ')');
        }
        $expertRows = $expertQuery
            ->select($select)
            ->where(['facility_id IN' => $ids, 'status' => self::RATING_STATUS])
            ->groupBy(['facility_id'])
            ->all();
        foreach ($expertRows as $row) {
            $id = (int)$row->get('facility_id');
            if (!isset($result[$id])) {
                continue;
            }
            $result[$id]['expertCount'] = (int)$row->get('total');
            $averages = [];
            foreach (['safety', 'comfort', 'cleanliness', 'equipment', 'service'] as $key) {
                $value = $row->get('rating_' . $key);
                $average = is_numeric($value) ? round((float)$value, 2) : null;
                $result[$id]['viewpoints'][$key] = $average;
                if ($average !== null) {
                    $averages[] = $average;
                }
            }
            $result[$id]['expertRating'] = $averages === [] ? null : round(array_sum($averages) / count($averages), 2);
        }

        return $result;
    }

    /**
     * 検索結果を facility_card.php / MapPins.php が受け取る形にまとめる。
     *
     * @param iterable<\App\Model\Entity\Facility> $facilities 施設の一覧（表示順）。
     * @param array<string, mixed> $context 利用者情報・現在日時・中心座標など。
     * @return list<array<string, mixed>>
     */
    public function formatSearchResults(iterable $facilities, array $context = []): array
    {
        $entities = [];
        foreach ($facilities as $facility) {
            if ($facility instanceof Facility) {
                $entities[] = $facility;
            }
        }
        if ($entities === []) {
            return [];
        }

        $ids = [];
        foreach ($entities as $entity) {
            $ids[] = (int)$entity->get('id');
        }
        $ratings = $this->getRatingSummaries($ids);
        $favoriteIds = $this->getFavoriteFacilityIds($ids, $context);
        $now = $context['now'] ?? null;
        $now = $now instanceof DateTimeInterface ? $now : new DateTimeImmutable();
        $isHoliday = ($context['isHoliday'] ?? false) === true;
        $center = $this->resolveCenter([], $context);

        $result = [];
        foreach ($entities as $entity) {
            $id = (int)$entity->get('id');
            $result[] = $this->formatFacility(
                $entity,
                $now,
                $isHoliday,
                $ratings[$id] ?? null,
                $favoriteIds,
                $center,
            );
        }

        return $result;
    }

    /**
     * 地図検索の結果（中心から近い順・範囲内件数・広げたときの増加件数）をまとめる。
     *
     * 距離・探索範囲の判定は PHP 側で行う（座標欠損の施設を外し、C 部品の
     * MapPins::numbered() と同じ順番にするため）。
     *
     * @param array<string, mixed> $filters 検索条件（lat / lng / range を含む）。
     * @param array<string, mixed> $context 利用者情報・現在日時など。
     * @return array{
     *   facilities: list<array<string, mixed>>,
     *   totalCount: int,
     *   range: int|null,
     *   nextCount: int,
     *   outOfRangeCount: int,
     *   center: array{lat: float, lng: float}|null
     * }
     */
    public function getMapResults(array $filters = [], array $context = []): array
    {
        $normalized = $this->normalizeSearchFilters($filters);
        $center = $this->resolveCenter($normalized, $context);
        $range = $normalized['range'];
        if ($center === null || $range === null) {
            return [
                'facilities' => [],
                'totalCount' => 0,
                'range' => null,
                'nextCount' => 0,
                'outOfRangeCount' => 0,
                'center' => null,
            ];
        }

        $candidates = [];
        $query = $this->find('search', filters: $filters, context: $context);
        foreach ($query->all() as $facility) {
            if (!$facility instanceof Facility) {
                continue;
            }
            $location = $facility->get('facility_location');
            $lat = is_object($location) && method_exists($location, 'get') ? $location->get('latitude') : null;
            $lng = is_object($location) && method_exists($location, 'get') ? $location->get('longitude') : null;
            $distance = FacilityDistance::kilometers($center['lat'], $center['lng'], $lat, $lng);
            if ($distance === null) {
                continue;
            }
            $candidates[] = ['facility' => $facility, 'distance' => $distance];
        }

        usort($candidates, function (array $a, array $b): int {
            return $a['distance'] <=> $b['distance']
                ?: ((int)$a['facility']->get('id') <=> (int)$b['facility']->get('id'));
        });

        $inside = [];
        $nextRange = MapRange::next($range);
        $nextCount = 0;
        $outOfRangeCount = 0;
        foreach ($candidates as $candidate) {
            $distance = $candidate['distance'];
            if ($distance <= $range) {
                $inside[] = $candidate['facility'];
                continue;
            }
            $outOfRangeCount++;
            if ($nextRange !== null && $distance <= $nextRange) {
                $nextCount++;
            }
        }

        $facilities = $this->formatSearchResults($inside, $context + ['center' => $center]);

        return [
            'facilities' => $facilities,
            'totalCount' => count($inside),
            'range' => $range,
            'nextCount' => $nextCount,
            'outOfRangeCount' => $outOfRangeCount,
            'center' => $center,
        ];
    }

    /**
     * 検索結果の並び順を適用する。
     *
     * @param \Cake\ORM\Query\SelectQuery<\App\Model\Entity\Facility> $query Query.
     * @param string $sort 並び順キー。
     * @param string|null $keyword 検索キーワード（relevance 用）。
     * @return \Cake\ORM\Query\SelectQuery<\App\Model\Entity\Facility>
     */
    protected function applySearchSort(SelectQuery $query, string $sort, ?string $keyword): SelectQuery
    {
        if ($sort === 'newest') {
            return $query->orderByDesc('Facilities.created')->orderByDesc('Facilities.id');
        }
        if ($sort === 'rating') {
            // 専門家評価（5 観点の平均）と一般口コミ平均の合算が高い順。未評価は 0 として扱う。
            return $query
                ->orderByDesc($this->ratingOrderExpression($query))
                ->orderByDesc('Facilities.modified')
                ->orderByDesc('Facilities.id');
        }
        if ($sort === 'relevance' && $keyword !== null) {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $keyword) . '%';
            $query->bind(':relevance_keyword', $like, 'string');
            $score = $query->expr()->add(
                '(CASE'
                . ' WHEN Facilities.facility_name LIKE :relevance_keyword THEN 4'
                . ' WHEN Facilities.description LIKE :relevance_keyword THEN 3'
                . ' ELSE 1 END)',
            );

            return $query->orderByDesc($score)->orderByDesc('Facilities.modified')->orderByDesc('Facilities.id');
        }

        return $query->orderByDesc('Facilities.modified')->orderByDesc('Facilities.id');
    }

    /**
     * 評価順ソート用の式を作る。
     *
     * @param \Cake\ORM\Query\SelectQuery<\App\Model\Entity\Facility> $query Query.
     * @return \Cake\Database\Expression\QueryExpression
     */
    protected function ratingOrderExpression(SelectQuery $query): QueryExpression
    {
        $status = self::RATING_STATUS;

        return $query->expr()->add(
            '(COALESCE((SELECT AVG((ee.rating_safety + ee.rating_comfort + ee.rating_cleanliness'
            . ' + ee.rating_equipment + ee.rating_service) / 5.0) FROM expert_evaluations ee'
            . " WHERE ee.facility_id = Facilities.id AND ee.status = '" . $status . "'), 0)"
            . ' + COALESCE((SELECT AVG(r.rating) FROM reviews r'
            . " WHERE r.facility_id = Facilities.id AND r.status = '" . $status . "'), 0))",
        );
    }

    /**
     * 「いま営業中」の絞り込みを適用する。
     *
     * 当日の facility_special_hours（臨時休業・特別営業）を最優先し、
     * なければ facility_opening_hours の曜日行（無いときは祝日 row = 7）を見る。
     *
     * @param \Cake\ORM\Query\SelectQuery<\App\Model\Entity\Facility> $query Query.
     * @param array<string, mixed> $context 現在日時など。
     * @return void
     */
    protected function applyOpenNowFilter(SelectQuery $query, array $context): void
    {
        $now = $context['now'] ?? null;
        $date = null;
        if ($now instanceof DateTimeInterface) {
            $date = $now->format('Y-m-d');
            $dayOfWeek = (int)$now->format('w');
            $time = substr($now->format('H:i:s'), 0, 5);
        } else {
            $date = $context['date'] ?? null;
            $date = is_string($date) && preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $date) === 1 ? $date : null;
            $dayOfWeek = $context['dayOfWeek'] ?? (
                $date !== null ? (int)(new DateTimeImmutable($date))->format('w') : null
            );
            $time = $context['time'] ?? null;
            if (is_string($time) && preg_match('/\A(\d{2}:\d{2})(:\d{2})?\z/', $time, $matches) === 1) {
                $time = $matches[1];
            }
        }
        $isHoliday = ($context['isHoliday'] ?? false) === true || $dayOfWeek === self::HOLIDAY_DAY_OF_WEEK;
        if (
            !is_int($dayOfWeek) || $dayOfWeek < 0 || $dayOfWeek > self::HOLIDAY_DAY_OF_WEEK
            || !is_string($time) || preg_match('/\A\d{2}:\d{2}\z/', $time) !== 1
        ) {
            return;
        }

        $specialOpen = null;
        $noSpecialWithTimes = null;
        if ($date !== null) {
            // 臨時休業の日は、通常の営業時間に関係なく除外する。
            $query->where(
                $this->notExistsRow($query, 'sp_closed', 'facility_special_hours', [
                    'sp_closed.target_date' => $date,
                    'sp_closed.is_closed' => true,
                ]),
            );
            $specialOpen = $this->existsRow($query, 'sp_open', 'facility_special_hours', [
                'sp_open.target_date' => $date,
                'sp_open.is_closed' => false,
                'sp_open.open_time <=' => $time,
                'sp_open.close_time >=' => $time,
            ]);
            $noSpecialWithTimes = $this->notExistsRow($query, 'sp_time', 'facility_special_hours', [
                'sp_time.target_date' => $date,
                'sp_time.open_time IS NOT' => null,
                'sp_time.close_time IS NOT' => null,
            ]);
        }

        $regularDay = $isHoliday ? self::HOLIDAY_DAY_OF_WEEK : $dayOfWeek;
        $regular = $this->existsRow($query, 'oh', 'facility_opening_hours', [
            'oh.day_of_week' => $regularDay,
            'oh.is_closed' => false,
            'oh.is_unconfirmed' => false,
            'oh.open_time <=' => $time,
            'oh.close_time >=' => $time,
        ]);
        if (!$isHoliday) {
            $holidayOpen = $this->existsRow($query, 'oh_hol', 'facility_opening_hours', [
                'oh_hol.day_of_week' => self::HOLIDAY_DAY_OF_WEEK,
                'oh_hol.is_closed' => false,
                'oh_hol.is_unconfirmed' => false,
                'oh_hol.open_time <=' => $time,
                'oh_hol.close_time >=' => $time,
            ]);
            $noWeekdayRow = $this->notExistsRow($query, 'oh_day', 'facility_opening_hours', [
                'oh_day.day_of_week' => $dayOfWeek,
            ]);
            $regular = $query->expr()->add([
                'OR' => [
                    $regular,
                    $query->expr()->add(['AND' => [$holidayOpen, $noWeekdayRow]]),
                ],
            ]);
        }

        $normalHours = $noSpecialWithTimes === null
            ? $regular
            : $query->expr()->add(['AND' => [$noSpecialWithTimes, $regular]]);
        $open = $specialOpen === null
            ? $normalHours
            : $query->expr()->add(['OR' => [$specialOpen, $normalHours]]);
        $query->where($open);
    }

    /**
     * EXISTS (SELECT 1 FROM テーブル WHERE 別名.facility_id = Facilities.id AND ...) を作る。
     *
     * @param \Cake\ORM\Query\SelectQuery<\App\Model\Entity\Facility> $query 外側のクエリ
     * @param string $alias 別名
     * @param string $table テーブル名
     * @param array<string, mixed> $conditions 追加条件
     * @param bool $linkFacility facility_id の対応を条件に含めるか
     * @return \Cake\Database\Expression\QueryExpression
     */
    protected function existsRow(
        SelectQuery $query,
        string $alias,
        string $table,
        array $conditions = [],
        bool $linkFacility = true,
    ): QueryExpression {
        $where = $linkFacility
            ? [$alias . '.facility_id' => new IdentifierExpression('Facilities.id')] + $conditions
            : $conditions;
        $sub = $query->getConnection()->selectQuery()
            ->select(['1'])
            ->from([$alias => $table])
            ->where($where);

        return $query->expr()->exists($sub);
    }

    /**
     * NOT EXISTS (...) を作る。
     *
     * @param \Cake\ORM\Query\SelectQuery<\App\Model\Entity\Facility> $query 外側のクエリ
     * @param string $alias 別名
     * @param string $table テーブル名
     * @param array<string, mixed> $conditions 条件
     * @return \Cake\Database\Expression\QueryExpression
     */
    protected function notExistsRow(
        SelectQuery $query,
        string $alias,
        string $table,
        array $conditions,
    ): QueryExpression {
        $sub = $query->getConnection()->selectQuery()
            ->select(['1'])
            ->from([$alias => $table])
            ->where([$alias . '.facility_id' => new IdentifierExpression('Facilities.id')] + $conditions);

        return $query->expr()->notExists($sub);
    }

    /**
     * 中間テーブルを JOIN した EXISTS 条件を作る。
     *
     * @param \Cake\ORM\Query\SelectQuery<\App\Model\Entity\Facility> $query 外側のクエリ
     * @param string $joinAlias 中間テーブルの別名
     * @param string $joinTable 中間テーブル名
     * @param string $targetAlias 先テーブルの別名
     * @param string $targetTable 先テーブル名
     * @param array<string, mixed> $conditions 追加条件
     * @param string $targetKey 中間テーブル側の先テーブルへの外部キー名
     * @return \Cake\Database\Expression\QueryExpression
     */
    protected function existsJoin(
        SelectQuery $query,
        string $joinAlias,
        string $joinTable,
        string $targetAlias,
        string $targetTable,
        array $conditions,
        string $targetKey = 'condition_tag_id',
    ): QueryExpression {
        $sub = $query->getConnection()->selectQuery();
        $sub->select(['1'])
            ->from([$joinAlias => $joinTable])
            ->innerJoin([$targetAlias => $targetTable], [
                $targetAlias . '.id' => new IdentifierExpression($joinAlias . '.' . $targetKey),
            ])
            ->where(
                [$joinAlias . '.facility_id' => new IdentifierExpression('Facilities.id')] + $conditions,
            );

        return $query->expr()->exists($sub);
    }

    /**
     * 都道府県コード・都道府県名の両方を受け取って、照合候補を返す。
     *
     * @param string $value 都道府県コード（01〜47）または都道府県名。
     * @return list<string>
     */
    protected function prefectureValues(string $value): array
    {
        $values = [$value];
        if (FacilityLocation::isValidPrefecture($value)) {
            $values[] = FacilityLocation::PREFECTURES[$value];
        } else {
            $code = array_search($value, FacilityLocation::PREFECTURES, true);
            if (is_int($code) || is_string($code)) {
                $values[] = (string)$code;
            }
        }

        return array_values(array_unique($values));
    }

    /**
     * search_synonyms から、キーワードに関連するコード（正規化コード）を取り出す。
     *
     * @param string $keyword 検索キーワード。
     * @return list<string>
     */
    protected function expandSynonymCodes(string $keyword): array
    {
        $synonyms = $this->fetchTable('SearchSynonyms');
        assert($synonyms instanceof SearchSynonymsTable);
        $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $keyword) . '%';
        $rows = $synonyms->find()
            ->select(['normalized_code'])
            ->where(['keyword LIKE' => $like])
            ->limit(20)
            ->all();

        $codes = [];
        foreach ($rows as $row) {
            $code = $row->get('normalized_code');
            if (!is_string($code) || trim($code) === '') {
                continue;
            }
            $codes[] = trim($code);
            $codes[] = strtolower(trim($code));
        }

        return array_values(array_unique($codes));
    }

    /**
     * 中心座標を filters / context から取り出す。
     *
     * @param array<string, mixed> $filters 正規化済みの検索条件でも可。
     * @param array<string, mixed> $context コンテキスト（center または lat / lng）。
     * @return array{lat: float, lng: float}|null
     */
    protected function resolveCenter(array $filters, array $context): ?array
    {
        $center = $context['center'] ?? null;
        if (is_array($center)) {
            $lat = FacilityLocation::toNumber($center['lat'] ?? null);
            $lng = FacilityLocation::toNumber($center['lng'] ?? null);
            if (FacilityLocation::isValidPosition($lat, $lng)) {
                return ['lat' => (float)$lat, 'lng' => (float)$lng];
            }
        }
        $lat = FacilityLocation::toNumber($context['lat'] ?? $filters['lat'] ?? null);
        $lng = FacilityLocation::toNumber($context['lng'] ?? $filters['lng'] ?? null);

        return FacilityLocation::isValidPosition($lat, $lng)
            ? ['lat' => (float)$lat, 'lng' => (float)$lng]
            : null;
    }

    /**
     * お気に入りに登録済みの施設 ID をまとめて取得する。
     *
     * @param array<int> $facilityIds 施設 ID の一覧。
     * @param array<string, mixed> $context 利用者情報（userId / visitorKey）。
     * @return array<int, true>
     */
    protected function getFavoriteFacilityIds(array $facilityIds, array $context): array
    {
        $userId = $context['userId'] ?? null;
        $visitorKey = $context['visitorKey'] ?? null;
        $orConditions = [];
        if (is_numeric($userId)) {
            $orConditions['user_id'] = (int)$userId;
        }
        if (is_string($visitorKey) && $visitorKey !== '') {
            $orConditions['visitor_key'] = $visitorKey;
        }
        if ($facilityIds === [] || $orConditions === []) {
            return [];
        }

        $favoritesTable = $this->fetchTable('Favorites');
        assert($favoritesTable instanceof FavoritesTable);
        $rows = $favoritesTable->find()
            ->select(['facility_id'])
            ->where([
                'facility_id IN' => $facilityIds,
                'OR' => $orConditions,
            ])
            ->distinct(['facility_id'])
            ->all();

        $result = [];
        foreach ($rows as $row) {
            $id = (int)$row->get('facility_id');
            $result[$id] = true;
        }

        return $result;
    }

    /**
     * 施設 1 件をカード・地図ピン・施設詳細の共通の形に整形する。
     *
     * @param \App\Model\Entity\Facility $facility 関連を含む施設 Entity。
     * @param \DateTimeInterface $now 現在日時。
     * @param bool $isHoliday 祝日か。
     * @param array<string, mixed>|null $rating getRatingSummaries() の 1 件分。
     * @param array<int, true> $favoriteIds お気に入り済みの施設 ID。
     * @param array{lat: float, lng: float}|null $center 中心座標。
     * @return array<string, mixed>
     */
    protected function formatFacility(
        Facility $facility,
        DateTimeInterface $now,
        bool $isHoliday,
        ?array $rating,
        array $favoriteIds,
        ?array $center,
    ): array {
        $id = (int)$facility->get('id');
        $status = $facility->get('status');
        $displayStatus = $status === FacilityStatuses::CLOSED ? FacilityStatuses::CLOSED : FacilityStatuses::PUBLIC;
        $location = $facility->get('facility_location');
        $category = $facility->get('facility_category');
        $petCondition = $facility->get('facility_pet_condition');
        $accessibility = $facility->get('facility_accessibility');

        $lat = $this->entityField($location, 'latitude');
        $lng = $this->entityField($location, 'longitude');
        $distance = $center !== null
            ? FacilityDistance::kilometers($center['lat'], $center['lng'], $lat, $lng)
            : null;
        $hours = FacilityHours::describe($facility, $now, $isHoliday);

        return [
            'id' => $id,
            'code' => (string)$facility->get('facility_code'),
            'name' => (string)$facility->get('facility_name'),
            'status' => $displayStatus,
            'description' => (string)$facility->get('description'),
            'phoneNumber' => $facility->get('phone_number'),
            'budget' => $facility->get('budget'),
            'reopenDate' => $facility->get('reopen_date'),
            'image' => $this->mainPhoto($facility),
            'imageStock' => false,
            'category' => $this->entityField($category, 'name'),
            'region' => $this->regionText($location),
            'prefecture' => $this->entityField($location, 'prefecture'),
            'city' => $this->entityField($location, 'city'),
            'addressDetail' => $this->entityField($location, 'address_detail'),
            'stationName' => $this->entityField($location, 'station_name'),
            'walkMinutes' => $this->entityField($location, 'walk_minutes'),
            'accessText' => $this->entityField($location, 'access_text'),
            'lat' => FacilityLocation::toNumber($lat),
            'lng' => FacilityLocation::toNumber($lng),
            'distance' => $distance,
            'hours' => $hours['hours'],
            'isOpen' => $hours['isOpen'],
            'schedule' => $hours['schedule'],
            'expertRating' => $rating['expertRating'] ?? null,
            'generalRating' => $rating['generalRating'] ?? null,
            'reviewCount' => $rating['reviewCount'] ?? 0,
            'expertCount' => $rating['expertCount'] ?? 0,
            'viewpointAverages' => $rating['viewpoints'] ?? [],
            'conditions' => $this->cardConditions($facility),
            'favorited' => isset($favoriteIds[$id]),
            'dogConditions' => $this->dogConditions($facility, $petCondition),
            'accessibility' => $this->accessibilityInfo($accessibility),
            'openingHours' => $this->openingHoursInfo($facility),
            'specialHours' => $this->specialHoursInfo($facility),
        ];
    }

    /**
     * 代表画像の場所を取り出す（is_main 優先、次に display_order）。
     *
     * @param \App\Model\Entity\Facility $facility 施設
     * @return string|null
     */
    protected function mainPhoto(Facility $facility): ?string
    {
        $photos = $this->entityRows($facility->get('facility_photos'));
        usort($photos, function (array $a, array $b): int {
            $aConfirmed = ($a['rights_confirmed'] ?? false) === true ? 0 : 1;
            $bConfirmed = ($b['rights_confirmed'] ?? false) === true ? 0 : 1;
            $aMain = ($a['is_main'] ?? false) === true ? 0 : 1;
            $bMain = ($b['is_main'] ?? false) === true ? 0 : 1;
            $aOrder = is_numeric($a['display_order'] ?? null) ? (int)$a['display_order'] : 999;
            $bOrder = is_numeric($b['display_order'] ?? null) ? (int)$b['display_order'] : 999;

            return $aConfirmed <=> $bConfirmed ?: $aMain <=> $bMain ?: $aOrder <=> $bOrder;
        });
        foreach ($photos as $photo) {
            $path = $photo['image_path'] ?? null;
            if (is_string($path) && trim($path) !== '') {
                return trim($path);
            }
        }

        return null;
    }

    /**
     * 地域の表示文を作る（例：東京都 渋谷区）。
     *
     * @param mixed $location FacilityLocation Entity。
     * @return string
     */
    protected function regionText(mixed $location): string
    {
        $prefecture = $this->entityField($location, 'prefecture');
        if (is_string($prefecture) && isset(FacilityLocation::PREFECTURES[$prefecture])) {
            $prefecture = FacilityLocation::PREFECTURES[$prefecture];
        }
        $values = [
            $prefecture,
            $this->entityField($location, 'city'),
            $this->entityField($location, 'address_detail'),
        ];
        $parts = [];
        foreach ($values as $part) {
            if (is_string($part) && trim($part) !== '') {
                $parts[] = trim($part);
            }
        }

        return implode(' ', $parts);
    }

    /**
     * カードに出す主な対応条件の名前を最大 3 件まで返す。
     *
     * @param \App\Model\Entity\Facility $facility 施設
     * @return list<string>
     */
    protected function cardConditions(Facility $facility): array
    {
        $names = [];
        foreach ($this->entityRows($facility->get('facility_condition_tags')) as $row) {
            $name = $this->entityField($row['condition_tag'] ?? null, 'name');
            if (is_string($name) && trim($name) !== '' && !in_array(trim($name), $names, true)) {
                $names[] = trim($name);
            }
        }
        foreach ($this->entityRows($facility->get('facility_dog_sizes')) as $row) {
            if (($row['is_allowed'] ?? false) !== true) {
                continue;
            }
            $name = $this->entityField($row['dog_size'] ?? null, 'name');
            if (is_string($name) && trim($name) !== '' && !in_array(trim($name), $names, true)) {
                $names[] = trim($name);
            }
        }

        return array_slice($names, 0, self::CARD_CONDITION_LIMIT);
    }

    /**
     * 犬の同伴条件を表示用の形にまとめる（施設詳細用）。
     *
     * @param \App\Model\Entity\Facility $facility 施設
     * @param mixed $petCondition FacilityPetCondition Entity。
     * @return array<string, mixed>
     */
    protected function dogConditions(Facility $facility, mixed $petCondition): array
    {
        $sizes = [];
        foreach ($this->entityRows($facility->get('facility_dog_sizes')) as $row) {
            $size = $row['dog_size'] ?? null;
            $name = $this->entityField($size, 'name');
            $code = $this->entityField($size, 'size_code');
            if (is_string($name) && $name !== '') {
                $sizes[] = [
                    'code' => is_string($code) ? $code : null,
                    'name' => $name,
                    'isAllowed' => ($row['is_allowed'] ?? false) === true,
                    'notes' => $row['notes'] ?? null,
                ];
            }
        }
        $tags = [];
        foreach ($this->entityRows($facility->get('facility_condition_tags')) as $row) {
            $tag = $row['condition_tag'] ?? null;
            $name = $this->entityField($tag, 'name');
            $code = $this->entityField($tag, 'code');
            if (is_string($name) && $name !== '') {
                $tags[] = ['code' => is_string($code) ? $code : null, 'name' => $name];
            }
        }

        return [
            'availableArea' => $this->entityField($petCondition, 'available_area'),
            'leadRule' => $this->entityField($petCondition, 'lead_rule'),
            'facilityRules' => $this->entityField($petCondition, 'facility_rules'),
            'notes' => $this->entityField($petCondition, 'notes'),
            'status' => $this->entityField($petCondition, 'status'),
            'lastConfirmed' => $this->entityField($petCondition, 'last_confirmed'),
            'sizes' => $sizes,
            'tags' => $tags,
        ];
    }

    /**
     * バリアフリー情報を表示用の形にまとめる（施設詳細用）。
     *
     * @param mixed $accessibility FacilityAccessibility Entity。
     * @return array<string, mixed>
     */
    protected function accessibilityInfo(mixed $accessibility): array
    {
        $get = fn(string $field): mixed => $this->entityField($accessibility, $field);

        return [
            'toilet' => $get('wheelchair_toilet'),
            'elevator' => $get('elevator'),
            'assistanceDog' => $get('assistance_dog_info'),
            'checkedOn' => $get('confirmed_date'),
            'checkedByUserId' => $get('confirmed_by_user_id'),
            'items' => [
                'toilet' => $get('wheelchair_toilet'),
                'elevator' => $get('elevator'),
                'assistance_dog' => $get('assistance_dog_info'),
            ],
        ];
    }

    /**
     * 通常営業時間の一覧を表示用にまとめる。
     *
     * @param \App\Model\Entity\Facility $facility 施設
     * @return list<array<string, mixed>>
     */
    protected function openingHoursInfo(Facility $facility): array
    {
        $result = [];
        foreach ($this->entityRows($facility->get('facility_opening_hours')) as $row) {
            $result[] = [
                'dayOfWeek' => is_numeric($row['day_of_week'] ?? null) ? (int)$row['day_of_week'] : null,
                'openTime' => $this->shortTime($row['open_time'] ?? null),
                'closeTime' => $this->shortTime($row['close_time'] ?? null),
                'isClosed' => ($row['is_closed'] ?? false) === true,
                'isUnconfirmed' => ($row['is_unconfirmed'] ?? false) === true,
            ];
        }

        return $result;
    }

    /**
     * 特別営業・臨時休業の一覧を表示用にまとめる。
     *
     * @param \App\Model\Entity\Facility $facility 施設
     * @return list<array<string, mixed>>
     */
    protected function specialHoursInfo(Facility $facility): array
    {
        $result = [];
        foreach ($this->entityRows($facility->get('facility_special_hours')) as $row) {
            $date = $row['target_date'] ?? null;
            $result[] = [
                'targetDate' => $date instanceof DateTimeInterface
                    ? $date->format('Y-m-d')
                    : (is_object($date) && method_exists($date, 'format') ? $date->format('Y-m-d') : $date),
                'openTime' => $this->shortTime($row['open_time'] ?? null),
                'closeTime' => $this->shortTime($row['close_time'] ?? null),
                'isClosed' => ($row['is_closed'] ?? false) === true,
                'note' => $row['note'] ?? null,
            ];
        }

        return $result;
    }

    /**
     * 時刻を HH:MM にそろえる。
     *
     * @param mixed $value 時刻
     * @return string|null
     */
    protected function shortTime(mixed $value): ?string
    {
        if ($value instanceof DateTimeInterface || (is_object($value) && method_exists($value, 'format'))) {
            return $value->format('H:i');
        }
        if (is_string($value) && preg_match('/\A(\d{2}:\d{2})(:\d{2})?\z/', $value, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Entity または配列から 1 つのフィールドを取り出す。
     *
     * @param mixed $source Entity または連想配列
     * @param string $field フィールド名
     * @return mixed
     */
    protected function entityField(mixed $source, string $field): mixed
    {
        if (is_array($source)) {
            return $source[$field] ?? null;
        }
        if (is_object($source) && method_exists($source, 'get')) {
            return $source->get($field);
        }

        return null;
    }

    /**
     * Entity のコレクションなどを連想配列の行の一覧にする。
     *
     * @param mixed $value 関連の値
     * @return list<array<string, mixed>>
     */
    protected function entityRows(mixed $value): array
    {
        $result = [];
        if ($value === null) {
            return $result;
        }
        $items = is_iterable($value) ? $value : [$value];
        foreach ($items as $item) {
            if (is_array($item)) {
                $result[] = $item;
            } elseif (is_object($item) && method_exists($item, 'toArray')) {
                $array = $item->toArray();
                if (is_array($array)) {
                    $result[] = $array;
                }
            }
        }

        return $result;
    }

    /**
     * 配列/スカラー値から、空でない文字列だけを取り出す。
     *
     * @param mixed $value 値。
     * @return list<string>
     */
    protected function stringValues(mixed $value): array
    {
        $values = is_array($value) ? $value : ($value === null ? [] : [$value]);
        $result = [];
        foreach ($values as $item) {
            if (!is_scalar($item)) {
                continue;
            }
            $text = trim((string)$item);
            if ($text === '' || in_array($text, $result, true)) {
                continue;
            }
            $result[] = $text;
        }

        return $result;
    }

    /**
     * 配列/スカラー値から、整数として扱える値だけを取り出す。
     *
     * @param mixed $value 値。
     * @return list<int>
     */
    protected function integerValues(mixed $value): array
    {
        $result = [];
        foreach ($this->stringValues($value) as $item) {
            if (preg_match('/\A[1-9][0-9]*\z/', $item) !== 1) {
                continue;
            }
            $int = (int)$item;
            if (!in_array($int, $result, true)) {
                $result[] = $int;
            }
        }

        return $result;
    }

    /**
     * チェック系の値が有効かどうかを判定する。
     *
     * @param mixed $value 値。
     * @return bool
     */
    protected function isEnabled(mixed $value): bool
    {
        return in_array($value, ['1', 1, true, 'true', 'on'], true);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('facility_code')
            ->maxLength('facility_code', 50)
            ->requirePresence('facility_code', 'create')
            ->notEmptyString('facility_code')
            ->add('facility_code', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('facility_name')
            ->maxLength('facility_name', 40)
            ->requirePresence('facility_name', 'create')
            ->notEmptyString('facility_name');

        $validator
            ->integer('facility_category_id')
            ->notEmptyString('facility_category_id');

        $validator
            ->scalar('description')
            ->maxLength('description', 300)
            ->requirePresence('description', 'create')
            ->notEmptyString('description');

        $validator
            ->scalar('phone_number')
            ->maxLength('phone_number', 20)
            ->allowEmptyString('phone_number');

        $validator
            ->scalar('budget')
            ->maxLength('budget', 40)
            ->allowEmptyString('budget');

        $validator
            ->boolean('is_all_year_open')
            ->notEmptyString('is_all_year_open');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->notEmptyString('status')
            ->inList('status', ['draft', 'published', 'closed', 'private'], '施設の状態が正しくありません。');

        $validator
            ->date('reopen_date')
            ->allowEmptyDate('reopen_date');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['facility_code']), ['errorField' => 'facility_code']);
        $rules->add(
            $rules->existsIn(['facility_category_id'], 'FacilityCategories'),
            ['errorField' => 'facility_category_id'],
        );

        return $rules;
    }
}
