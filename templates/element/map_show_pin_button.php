<?php
/*
 * 【このファイルは？】
 * 地図の下の一覧の各施設に置く「地図で見る」ボタン。押すと、同じ施設のピンを地図の上で選んだ状態にする。
 * 設計書 SCR-003 の MAP-007（ピン選択・一覧連動）の「一覧選択」にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string $code 公開用の施設 ID。空のときは、ピンと対応させられないので何も出さない
 * @var string $name 施設名。読み上げで、どの施設のボタンかが分かるようにする
 */

// 使い方：一覧（map_facility_list.php）の施設 1 件ずつの中に置く。
// 例：$this->element('map_show_pin_button', ['code' => $pin['code'], 'name' => $pin['name']])
// 施設名のリンクは詳細へ移動するので（MAP-007 の詳細）、ピンを選ぶ操作は別のボタンにしている。
// JavaScript がないと動かないので hidden にしてある。動きの決まりは map_pin_summary.php に書いてある。
if ($code === '') {
    return;
}
?>
<button
    type="button"
    class="map-show-pin"
    aria-label="<?= h($name) ?>を地図で見る"
    aria-pressed="false"
    data-map-show-pin
    data-map-facility="<?= h($code) ?>"
    hidden
>地図で見る</button>
