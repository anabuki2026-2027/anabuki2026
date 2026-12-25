<?php
/*
 * 【このファイルは？】
 * 地図の下に出す施設の一覧。ピンと同じ施設を、同じ番号・同じ順番（中心から近い順）で並べ、施設詳細へ移動できるようにする。
 * 設計書 SCR-003 の MAP-012（地図下部の施設一覧・詳細遷移）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\FacilityStatuses;
use App\View\MapPins;

/**
 * @var \App\View\AppView $this
 * @var iterable<mixed> $facilities 施設（中心から近い順）。ピン（map_pins.php）と同じものを渡す。
 *   項目は src/View/MapPins.php の表
 */

// 使い方：検索結果をまとめた部品（map_results.php）の中に置く。
// 例：$this->element('map_facility_list', ['facilities' => $facilities])
// 番号と件数（最大 100 件。C チーム決定事項 10）は、ピンと同じ MapPins::numbered() で決めるので、ずれない。
// 座標がない施設は、ピンも距離も出せないので、一覧にも出さない。
$pins = MapPins::numbered($facilities);

// 0 件の案内は map_pins.php が出すので、ここでは何も出さない。
if ($pins === []) {
    return;
}

/*
 * 【E チームへ：動き】
 * ピンとの連動は map_pin_summary.php に書いてある。この一覧は、JavaScript がなくても見られて、詳細へ移動できる。
 *
 * 【E チームへ：見た目】
 * - .map-facility-list__items：モック 03-search-map.png の地図の下。PC は 3 列、タブレットは 2 列、スマートフォンは 1 列
 *   （C チームの決めた画面幅）。番号は .map-facility__number で出しているので、ol の番号は list-style で消す。
 * - .map-facility[data-map-selected]：ピンで選ばれている施設。色だけでなく、枠などでも分かるようにする。
 * - .map-facility__status--closed：「休業中」の印。
 */
?>
<section class="map-facility-list" aria-labelledby="map-facility-list-title">
    <h2 class="map-facility-list__title" id="map-facility-list-title">お店の一覧</h2>
    <ol class="map-facility-list__items">
        <?php foreach ($pins as $number => $pin) : ?>
            <?php
            $category = MapPins::text($pin['category'] ?? null);
            $distance = MapPins::distanceLabel($pin['distance'] ?? null);
            $detailUrl = MapPins::detailUrl($pin['code'], $this->getRequest()->getQueryParams());
            $hours = MapPins::text($pin['hours'] ?? null);
            $conditions = is_array($pin['conditions'] ?? null)
                ? array_filter(array_map(MapPins::text(...), $pin['conditions']))
                : [];
            // 休業中は、営業中と誤解させないように、営業時間と同伴条件を出さない（チーム横断 提案事項「施設の状態」）。
            $isClosed = ($pin['status'] ?? null) === FacilityStatuses::CLOSED;
            ?>
            <li
                class="map-facility"
                tabindex="-1"
                data-map-list-item
                data-map-facility="<?= h($pin['code']) ?>"
            >
                <?= $this->element('facility_image', [
                    'name' => $pin['name'],
                    'src' => $pin['image'] ?? null,
                    'alt' => null,
                    'stock' => $pin['imageStock'] ?? null,
                    'variant' => 'card',
                ]) ?>
                <div class="map-facility__body">
                    <p class="map-facility__meta">
                        <span class="map-facility__number"><?= h((string)$number) ?>番</span>
                        <?php if ($category !== '') : ?>
                            <span class="map-facility__category"><?= h($category) ?></span>
                        <?php endif; ?>
                        <?php if ($distance !== '') : ?>
                            <span class="map-facility__distance">中心から直線で<?= h($distance) ?></span>
                        <?php endif; ?>
                    </p>
                    <h3 class="map-facility__name">
                        <?php if ($detailUrl !== '') : ?>
                            <a
                                class="map-facility__link"
                                href="<?= $this->Url->build($detailUrl) ?>"
                                data-map-link-keys="back[lat],back[lng],back[zoom]"
                            ><?= h($pin['name']) ?></a>
                        <?php else : ?>
                            <?= h($pin['name']) ?>
                        <?php endif; ?>
                    </h3>
                    <p class="map-facility__ratings">
                        <span>専門家評価：<?= h(MapPins::ratingLabel($pin['expertRating'] ?? null)) ?></span>
                        <span>一般口コミ：<?= h(MapPins::ratingLabel($pin['generalRating'] ?? null)) ?></span>
                    </p>
                    <?php if ($isClosed) : ?>
                        <p class="map-facility__status map-facility__status--closed">休業中</p>
                    <?php else : ?>
                        <p class="map-facility__status"><?= h($hours !== '' ? $hours : '営業時間を確認してください') ?></p>
                        <?php if ($conditions !== []) : ?>
                            <ul class="map-facility__conditions" aria-label="主な条件">
                                <?php foreach ($conditions as $condition) : ?>
                                    <li><?= h($condition) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else : ?>
                            <p class="map-facility__conditions-empty">同伴条件は確認中です</p>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?= $this->element('map_show_pin_button', ['code' => $pin['code'], 'name' => $pin['name']]) ?>
                </div>
            </li>
        <?php endforeach; ?>
    </ol>
    <p class="map-facility-list__note">営業時間や同伴条件は変わることがあります。来店前にご確認ください。</p>
</section>
