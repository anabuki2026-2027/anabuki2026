<?php
/*
 * 【このファイルは？】
 * 地図検索画面（SCR-003）。表示切り替え（リスト・地図・AI）と、地図・施設のピン・施設の一覧を出す。
 * http://localhost:8765/map で開く（src/Controller/MapController.php が表示する）。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\MapUrl;

/**
 * @var \App\View\AppView $this
 * @var array{lat: mixed, lng: mixed}|null $center 検索の中心。D チームから受け取る（まだ渡されていない）
 * @var int|null $range 検索範囲（km）。D チームから受け取る（まだ渡されていない）
 * @var iterable<mixed>|null $facilities 施設（項目は src/View/MapPins.php の表）。D チームから受け取る（まだ渡されていない）。
 *   null のとき（渡されていない・読み込めなかった）は、0 件と区別して、ピン・0 件の案内・「現在地を使う」を出さない
 * @var int|null $totalCount 条件に合う施設の総件数。D チームから受け取る（まだ渡されていない）
 * @var int|null $nextCount 検索範囲を 1 段階広げると増える件数。D チームから受け取る（まだ渡されていない）
 */

$this->assign('title', '地図でお店を探す | イヌノコト');
$this->assign('navCurrent', 'map');

// URL に残っている地図の状態（MAP-014）。D チームから中心・検索範囲が渡されないときは、確かめた URL の値で元に戻す。
$mapState = MapUrl::normalize($this->getRequest()->getQueryParams());
$urlCenter = isset($mapState['lat'], $mapState['lng'])
    ? ['lat' => $mapState['lat'], 'lng' => $mapState['lng']]
    : null;

// 表示切り替えは、地図が表示できないときもリストへ移れるように、いつも出す（MAP-001「エラー時」）。
// .map-page の見た目は E チームが CSS で付ける（モック 03-search-map.png）。
?>
<div class="map-page">
    <h1 class="map-page__title">お店を探す</h1>
    <?= $this->element('search_view_switch', ['current' => 'map']) ?>
    <?php if (isset($facilities)) : ?>
        <?= $this->element('map_current_location', ['resultsId' => 'map-results']) ?>
        <?= $this->element('map_reset_link') ?>
    <?php endif; ?>
    <?= $this->element('map_url_state') ?>
    <?= $this->element('map_canvas', [
        'center' => $center ?? $urlCenter,
        'range' => $range ?? (isset($mapState['range']) ? (int)$mapState['range'] : null),
        'zoom' => isset($mapState['zoom']) ? (int)$mapState['zoom'] : null,
    ]) ?>
    <?php if (isset($facilities)) : ?>
        <?= $this->element('map_pin_summary') ?>
        <?php // 現在地などで探し直したときに、中身だけを入れかえる場所。 ?>
        <?= $this->element('async_region', [
            'id' => 'map-results',
            'label' => '地図の検索結果',
            'content' => $this->element('map_results', [
                'facilities' => $facilities,
                'totalCount' => $totalCount ?? null,
                'range' => $range ?? null,
                'nextCount' => $nextCount ?? null,
            ]),
            'loadingMessage' => 'お店を探しています…',
        ]) ?>
    <?php endif; ?>
</div>
