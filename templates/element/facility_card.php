<?php
/*
 * 【このファイルは？】
 * 検索結果に出す、施設 1 件分のカード。施設画像・カテゴリ・地域・営業情報・施設名・評価・口コミの件数・対応条件と、
 * 施設詳細へのリンク、お気に入りのボタンを表示する。情報が欠けていても、カードが崩れないようにする。
 * 設計書 SCR-002 の SRC-018（施設カード表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\FacilityLocation;
use App\View\FacilityStatuses;
use App\View\MapPins;

/**
 * @var \App\View\AppView $this
 * @var array<string, mixed> $facility 施設 1 件。項目は下の表
 */

/*
 * 使い方：facility_card_list.php が、施設の数だけこの部品を並べる。画面のファイルからは、そちらを使う。
 *
 * 【施設 1 件の項目】（名前は仮。地図の一覧（src/View/MapPins.php の表）とそろえている。B・D チームと決まったら書きかえる）
 * | 名前          | 中身                                                     | ないとき                       |
 * | id            | 施設の id（1 以上の整数）。お気に入りのボタンに使う      | お気に入りのボタンを出さない   |
 * | code          | 公開用の施設 ID。施設詳細の URL に使う                   | リンクを出さない               |
 * | name          | 施設名                                                   | 「名称未登録」                 |
 * | status        | 公開状態（FacilityStatuses の値）。closed なら「休業中」 | 公開として扱う                 |
 * | image         | 代表画像の場所                                           | 共通の代替画像                 |
 * | imageStock    | 運営が用意した既定の写真なら true                        | 施設の写真として扱う           |
 * | category      | カテゴリの名前（例：カフェ）                             | 出さない                       |
 * | region        | 地域の名前（例：東京都 渋谷区）                          | 出さない                       |
 * | hours         | 今の営業情報の文（例：営業中 18:00まで、本日定休日）     | 「営業時間を確認してください」 |
 * | isOpen        | 今営業中なら true、営業時間外なら false（印の色に使う）  | 色を付けない                   |
 * | schedule      | 営業時間の文（例：10:00～18:00・定休日 水曜日）          | 出さない                       |
 * | expertRating  | 専門家評価の平均（1～5）                                 | 「未評価」                     |
 * | generalRating | 一般口コミの平均（1～5）                                 | 「未評価」                     |
 * | reviewCount   | 口コミの件数（0 以上の整数）                             | 出さない                       |
 * | conditions    | 主な対応条件の名前の配列（例：小型犬、テラス席）         | 「同伴条件は確認中です」       |
 * | favorited     | お気に入りに登録済みなら true、未登録なら false          | 操作不可の表示になる           |
 *
 * 【表示の決まり】
 * ・評価がないとき・1～5 の数でないときは「未評価」と出し、0 点と誤解させない（SRC-018「評価なし」）。
 *   評価の名前は「専門家」と「一般」（チーム横断 提案事項「名称」。モックの「有識者」は使わない。favorite_card.php と同じ）。
 * ・休業中の施設は「休業中」の印を付け、営業情報・営業時間・対応条件を出さない（チーム横断 提案事項「施設の状態」）。
 * ・下書き・非公開などの施設は、渡されても何も出さない（SRC-018「表示条件」）。B チームが検索から外すのが基本で、これは念のため。
 * ・施設詳細へのリンクは、施設名と「詳細を見る」（SRC-019「操作方法」）。詳細から同じ検索結果へ戻れるように、
 *   今の検索条件を back[...] に付ける（back_to_search.php）。
 * ・カード全体を <a> で囲まない（中にお気に入りのボタンがあるため。favorite_card.php と同じ）。
 */

$facility = isset($facility) && is_array($facility) ? $facility : [];

$status = $facility['status'] ?? FacilityStatuses::PUBLIC;
if (!in_array($status, [FacilityStatuses::PUBLIC, FacilityStatuses::CLOSED], true)) {
    return;
}
$isClosed = $status === FacilityStatuses::CLOSED;

$name = MapPins::text($facility['name'] ?? null);
$name = $name !== '' ? $name : '名称未登録';
$category = MapPins::text($facility['category'] ?? null);
$region = MapPins::text($facility['region'] ?? null);
$hours = MapPins::text($facility['hours'] ?? null);
$schedule = MapPins::text($facility['schedule'] ?? null);
$conditions = is_array($facility['conditions'] ?? null)
    ? array_filter(array_map(MapPins::text(...), $facility['conditions']), fn(string $text): bool => $text !== '')
    : [];
// 営業中かどうかの印。営業情報の文がないときは、分からない（unknown）にする。
$openState = match (true) {
    $hours === '' => 'unknown',
    ($facility['isOpen'] ?? null) === true => 'open',
    ($facility['isOpen'] ?? null) === false => 'closed',
    default => 'unknown',
};

$ratings = [];
foreach (['expert' => '専門家', 'general' => '一般'] as $ratingType => $ratingLabel) {
    $average = FacilityLocation::toNumber($facility[$ratingType . 'Rating'] ?? null);
    $ratings[$ratingType] = [
        'label' => $ratingLabel,
        'value' => $average !== null && $average >= 1 && $average <= 5 ? sprintf('%.1F', $average) : null,
    ];
}
$reviewCount = $facility['reviewCount'] ?? null;
$reviewCount = is_int($reviewCount) && $reviewCount >= 0 ? $reviewCount : null;

$facilityId = $facility['id'] ?? null;
$facilityId = is_scalar($facilityId) && preg_match('/\A[1-9][0-9]*\z/', (string)$facilityId)
    ? (string)$facilityId
    : null;

// 施設詳細の URL（/facilities/{施設ID}）は案（チーム横断 提案事項。D チームと合意前）。
// 付ける条件の名前は back_to_search.php と同じ（conditions と favorites は仮）。
$code = $facility['code'] ?? null;
$code = is_scalar($code) ? trim((string)$code) : '';
$detailUrl = null;
if ($code !== '') {
    $backKeys = [
        'q', 'prefecture', 'categories', 'sizes', 'conditions', 'access', 'openNow', 'favorites', 'sort', 'page',
    ];
    $backQuery = array_intersect_key($this->getRequest()->getQueryParams(), array_flip($backKeys));
    $detailQuery = http_build_query(['back' => $backQuery]);
    $detailUrl = '/facilities/' . rawurlencode($code) . ($detailQuery !== '' ? '?' . $detailQuery : '');
}

/*
 * 【E チームへ：見た目（モック 02-search-list.png の SRC-018 の赤枠）】
 * - .facility-card（カード）。画像を上、文字を下に置く。情報が少ないカードが並んでも、高さがそろうようにする。
 * - .facility-card__category（画像の左上に重ねる）、.facility-card__favorite（画像の右上に重ねる）。
 * - .facility-card__hours（営業情報）：data-open-state が open・closed・unknown。印の色だけで区別せず、文字を必ず見せる。
 * - .facility-card__closed（「休業中」の印）と .facility-card--closed（休業中のカード）。
 * - .facility-card__rating--empty（「未評価」）：0 点に見えないよう、点数とちがう見た目にする。
 * - .facility-card__conditions（対応条件の札。入りきらないときは折り返す）、.facility-card__more（「詳細を見る」。矢印付き）。
 * 【E チームへ：動き】画像の読み込みに失敗したときの差しかえは facility_image.php、お気に入りは favorite_button.php に書いてある。
 */
?>
<article class="facility-card<?= $isClosed ? ' facility-card--closed' : '' ?>">
    <div class="facility-card__media">
        <?= $this->element('facility_image', [
            'name' => $name,
            'src' => $facility['image'] ?? null,
            'alt' => null,
            'stock' => $facility['imageStock'] ?? null,
            'variant' => 'card',
        ]) ?>
        <?php if ($category !== '') : ?>
            <p class="facility-card__category"><?= h($category) ?></p>
        <?php endif; ?>
        <?php if ($facilityId !== null) : ?>
            <div class="facility-card__favorite">
                <?= $this->element('favorite_button', [
                    'facilityId' => $facilityId,
                    'facilityName' => $name,
                    'favorited' => $facility['favorited'] ?? null,
                    'variant' => 'card',
                ]) ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="facility-card__body">
        <?php if ($region !== '') : ?>
            <p class="facility-card__region"><?= h($region) ?></p>
        <?php endif; ?>
        <?php if ($isClosed) : ?>
            <p class="facility-card__closed">休業中</p>
        <?php else : ?>
            <p class="facility-card__hours" data-open-state="<?= h($openState) ?>">
                <?= h($hours !== '' ? $hours : '営業時間を確認してください') ?>
            </p>
        <?php endif; ?>

        <h3 class="facility-card__name">
            <?php if ($detailUrl !== null) : ?>
                <a class="facility-card__name-link" href="<?= $this->Url->build($detailUrl) ?>"><?= h($name) ?></a>
            <?php else : ?>
                <?= h($name) ?>
            <?php endif; ?>
        </h3>

        <dl class="facility-card__ratings">
            <?php foreach ($ratings as $ratingType => $rating) : ?>
                <div
                    class="facility-card__rating facility-card__rating--<?= h($ratingType) ?><?=
                        $rating['value'] === null ? ' facility-card__rating--empty' : '' ?>"
                >
                    <dt><?= h($rating['label']) ?><span class="visually-hidden">評価</span></dt>
                    <dd>
                        <?php if ($rating['value'] !== null) : ?>
                            <?= h($rating['value']) ?><span class="visually-hidden">（5 点満点）</span>
                        <?php else : ?>
                            未評価
                        <?php endif; ?>
                    </dd>
                </div>
            <?php endforeach; ?>
            <?php if ($reviewCount !== null) : ?>
                <div class="facility-card__review-count">
                    <dt>口コミ</dt>
                    <dd><?= h((string)$reviewCount) ?>件</dd>
                </div>
            <?php endif; ?>
        </dl>

        <?php if (!$isClosed) : ?>
            <?php if ($conditions !== []) : ?>
                <ul class="facility-card__conditions" aria-label="主な対応条件">
                    <?php foreach ($conditions as $condition) : ?>
                        <li><?= h($condition) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <p class="facility-card__conditions-empty">同伴条件は確認中です</p>
            <?php endif; ?>
            <?php if ($schedule !== '') : ?>
                <p class="facility-card__schedule">
                    <span class="visually-hidden">営業時間：</span><?= h($schedule) ?>
                </p>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($detailUrl !== null) : ?>
            <a class="facility-card__more" href="<?= $this->Url->build($detailUrl) ?>">
                詳細を見る<span class="visually-hidden">：<?= h($name) ?></span>
            </a>
        <?php endif; ?>
    </div>
</article>
