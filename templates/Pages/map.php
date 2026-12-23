<?php
/*
 * 【このファイルは？】
 * 地図検索画面（SCR-003）。今は、表示切り替え（リスト・地図・AI）と、地図がまだ使えないことの案内だけを出す。
 * http://localhost:8765/map で開く（src/Controller/MapController.php が表示する）。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 */

$this->assign('title', '地図でお店を探す | イヌノコト');
$this->assign('navCurrent', 'map');

// 表示切り替えは、地図が表示できないときもリストへ移れるように、いつも出す（MAP-001「エラー時」）。
// 地図（MAP-002）と施設の一覧（MAP-012）ができたら、下の案内と入れかえる。
// .map-page の見た目は E チームが CSS で付ける（モック 03-search-map.png）。
?>
<div class="map-page">
    <h1 class="map-page__title">お店を探す</h1>
    <?= $this->element('search_view_switch', ['current' => 'map']) ?>
    <p class="map-page__notice">
        地図は準備中です。上の「リスト」に切り替えると、同じ検索条件のままお店を探せます。
    </p>
</div>
