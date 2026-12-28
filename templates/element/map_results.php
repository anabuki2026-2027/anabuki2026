<?php
/*
 * 【このファイルは？】
 * 地図検索の結果（ピンと件数の案内、検索範囲を広げるリンク、施設の一覧）をまとめた部品。
 * 最初の表示と、画面内通信で探し直したあとの表示で、同じものを使う。
 * 設計書 SCR-003 の MAP-006（施設ピン表示）、MAP-010（検索範囲を広げる）、MAP-012（施設一覧）をまとめている。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var iterable<mixed> $facilities 施設（中心から近い順。項目は src/View/MapPins.php の表）
 * @var int|null $totalCount 今の範囲の総件数。省略すると、渡された施設の数
 * @var int|null $range 検索範囲（km。D チームが確かめた値）。中心がなく範囲で探していないときは null
 * @var int|null $nextCount 検索範囲を 1 段階広げると増える件数。分からないときは null
 */

// 使い方：templates/Pages/map.php で、async_region.php（id は map-results）の中身にする。
// D チームは、画面内通信の応答の data.html を、同じ部品で作る（async_region.php の「応答の形」）。
// 例：$this->createView()->element('map_results', compact('facilities', 'totalCount', 'range', 'nextCount'))
$facilityList = is_array($facilities) ? $facilities : iterator_to_array($facilities, false);
$total = isset($totalCount) && is_int($totalCount) ? $totalCount : count($facilityList);
?>
<div class="map-results">
    <?= $this->element('map_pins', ['facilities' => $facilityList, 'totalCount' => $total]) ?>
    <?php if (isset($range) && is_int($range)) : ?>
        <?= $this->element('map_widen_range', [
            'range' => $range,
            'total' => $total,
            'nextCount' => $nextCount ?? null,
        ]) ?>
    <?php endif; ?>
    <?= $this->element('map_facility_list', ['facilities' => $facilityList]) ?>
</div>
