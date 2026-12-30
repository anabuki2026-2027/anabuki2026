<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facilities（施設基本情報）テーブルをあつかう Table クラスです。
 * 施設の名称・概要などの基本情報の検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use App\View\BarrierFree;
use Cake\Database\Expression\QueryExpression;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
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
     * @var list<string>
     */
    public const SEARCH_SORTS = ['recommended', 'newest', 'rating'];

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
     * @param \Cake\ORM\Query\SelectQuery<\App\Model\Entity\Facility> $query Query.
     * @param array<string, mixed> $filters 検索条件。
     * @param array<string, mixed> $context 利用者情報など（favorites 判定用）。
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
                'FacilityPhotos',
                'FacilityOpeningHours',
                'FacilityConditionTags' => ['ConditionTags'],
                'FacilityDogSizes' => ['DogSizes'],
            ])
            ->distinct(['Facilities.id']);

        if ($filters['q'] !== null) {
            $keyword = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $filters['q']) . '%';
            $query->leftJoinWith('FacilityLocations');
            $query->where(function (QueryExpression $exp) use ($keyword): QueryExpression {
                return $exp->or(function (QueryExpression $or) use ($keyword): QueryExpression {
                    return $or
                        ->like('Facilities.facility_name', $keyword)
                        ->like('Facilities.description', $keyword)
                        ->like('FacilityLocations.prefecture', $keyword)
                        ->like('FacilityLocations.city', $keyword)
                        ->like('FacilityLocations.address_detail', $keyword)
                        ->like('FacilityLocations.station_name', $keyword);
                });
            });
        }

        if ($filters['prefecture'] !== null) {
            $query->matching('FacilityLocations', function (SelectQuery $q) use ($filters): SelectQuery {
                return $q->where(['FacilityLocations.prefecture' => $filters['prefecture']]);
            });
        }

        if ($filters['categories'] !== []) {
            $categoryIds = $this->integerValues($filters['categories']);
            $categoryNames = $this->stringValues($filters['categories']);
            if ($categoryIds !== [] || $categoryNames !== []) {
                $query->where(function (QueryExpression $exp) use ($categoryIds, $categoryNames): QueryExpression {
                    $conditions = $exp->or(
                        function (QueryExpression $or) use ($categoryIds, $categoryNames): QueryExpression {
                            if ($categoryIds !== []) {
                                $or->in('Facilities.facility_category_id', $categoryIds);
                            }
                            if ($categoryNames !== []) {
                                $or->in('FacilityCategories.name', $categoryNames);
                            }

                            return $or;
                        },
                    );

                    return $conditions;
                });
                $query->leftJoinWith('FacilityCategories');
            }
        }

        if ($filters['sizes'] !== []) {
            $query->matching('FacilityDogSizes.DogSizes', function (SelectQuery $q) use ($filters): SelectQuery {
                $sizeCodes = $this->stringValues($filters['sizes']);
                $sizeIds = $this->integerValues($filters['sizes']);
                $conditions = [];
                if ($sizeCodes !== []) {
                    $conditions['DogSizes.size_code IN'] = $sizeCodes;
                }
                if ($sizeIds !== []) {
                    $conditions['DogSizes.id IN'] = $sizeIds;
                }

                return $q->where(['OR' => $conditions]);
            });
        }

        if ($filters['conditions'] !== []) {
            $query->matching(
                'FacilityConditionTags.ConditionTags',
                function (SelectQuery $q) use ($filters): SelectQuery {
                    $codes = $this->stringValues($filters['conditions']);
                    $ids = $this->integerValues($filters['conditions']);
                    $conditions = [];
                    if ($codes !== []) {
                        $conditions['ConditionTags.code IN'] = $codes;
                    }
                    if ($ids !== []) {
                        $conditions['ConditionTags.id IN'] = $ids;
                    }

                    return $q->where(['OR' => $conditions]);
                },
            );
        }

        if ($filters['access'] !== []) {
            $query->matching('FacilityAccessibilities', function (SelectQuery $q) use ($filters): SelectQuery {
                $access = $this->stringValues($filters['access']);
                $conditions = [];
                $map = [
                    'toilet' => 'FacilityAccessibilities.wheelchair_toilet',
                    'elevator' => 'FacilityAccessibilities.elevator',
                    'assistance_dog' => 'FacilityAccessibilities.assistance_dog_info',
                ];
                foreach ($map as $key => $field) {
                    if (in_array($key, $access, true)) {
                        $conditions[$field] = BarrierFree::YES;
                    }
                }

                return $conditions === [] ? $q : $q->where($conditions);
            });
        }

        if ($filters['openNow']) {
            $now = $context['now'] ?? null;
            $dayOfWeek = $context['dayOfWeek'] ?? null;
            $time = $context['time'] ?? null;
            if ($now instanceof DateTimeInterface) {
                $dayOfWeek = (int)$now->format('w');
                $time = $now->format('H:i:s');
            }
            if (is_int($dayOfWeek) && is_string($time) && $time !== '') {
                $query->matching(
                    'FacilityOpeningHours',
                    function (SelectQuery $q) use ($dayOfWeek, $time): SelectQuery {
                        return $q->where([
                            'FacilityOpeningHours.day_of_week' => $dayOfWeek,
                            'FacilityOpeningHours.is_closed' => false,
                            'FacilityOpeningHours.is_unconfirmed' => false,
                            'FacilityOpeningHours.open_time <=' => $time,
                            'FacilityOpeningHours.close_time >=' => $time,
                        ]);
                    },
                );
            }
        }

        if ($filters['favorites']) {
            $userId = $context['userId'] ?? null;
            $visitorKey = $context['visitorKey'] ?? null;
            $query->matching('Favorites', function (SelectQuery $q) use ($userId, $visitorKey): SelectQuery {
                $conditions = [];
                if (is_numeric($userId)) {
                    $conditions['Favorites.user_id'] = (int)$userId;
                }
                if (is_string($visitorKey) && $visitorKey !== '') {
                    $conditions['Favorites.visitor_key'] = $visitorKey;
                }

                return $conditions === [] ? $q->where(['Favorites.id IS' => null]) : $q->where(['OR' => $conditions]);
            });
        }

        return $this->applySearchSort($query, $filters['sort']);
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
     *   page: int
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
        ];
    }

    /**
     * 検索結果用の並び順を適用する。
     *
     * @param \Cake\ORM\Query\SelectQuery<\App\Model\Entity\Facility> $query Query.
     * @param string $sort 並び順キー。
     * @return \Cake\ORM\Query\SelectQuery<\App\Model\Entity\Facility>
     */
    protected function applySearchSort(SelectQuery $query, string $sort): SelectQuery
    {
        // TODO: 'rating' は評価の集計方法が決まるまでの仮実装（更新日順）。
        return match ($sort) {
            'newest' => $query->orderByDesc('Facilities.created')->orderByDesc('Facilities.id'),
            'rating' => $query->orderByDesc('Facilities.modified')->orderByDesc('Facilities.id'),
            default => $query->orderByDesc('Facilities.modified')->orderByDesc('Facilities.id'),
        };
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
            'prefecture' => [],
            'categories' => [],
            'sizes' => [],
            'conditions' => [],
            'access' => BarrierFree::ITEMS,
        ];

        // TODO: 都道府県の正しいマスタ（facility_locations.prefecture か regions か）が決まったら差し替える。
        $facilityLocations = $this->fetchTable('FacilityLocations');
        assert($facilityLocations instanceof FacilityLocationsTable);
        $locations = $facilityLocations->find()
            ->select(['prefecture'])
            ->where(['prefecture IS NOT' => null, 'prefecture <>' => ''])
            ->distinct(['prefecture'])
            ->orderByAsc('prefecture')
            ->all();
        foreach ($locations as $location) {
            $prefecture = $location->get('prefecture');
            if (is_string($prefecture) && $prefecture !== '') {
                $options['prefecture'][$prefecture] = $prefecture;
            }
        }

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
