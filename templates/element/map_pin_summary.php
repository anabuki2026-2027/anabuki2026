<?php
/*
 * 【このファイルは？】
 * 地図検索で、選んだピンの施設の概要（番号・施設名・距離・詳細へのリンク）を出す場所。最初は隠しておく。
 * ピンと一覧を連動させる決まりも、ここにまとめている。設計書 SCR-003 の MAP-007（ピン選択・一覧連動）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 */

// 使い方：地図検索画面（templates/Pages/map.php）で、地図（map_canvas.php）のすぐ下に 1 つだけ置く。
// 例：$this->element('map_pin_summary')
// ピンは JavaScript がないと出ないので、この場所も最初は hidden にしてある。

/*
 * 【目印】同じ施設かどうかは、data-map-facility（公開用の施設 ID）が同じかで見分ける。
 * 番号は、探し直すと変わるので使わない。
 * | 目印                    | 場所                                                                   |
 * | [data-map-pin]          | 地図のピン（map_pins.php）                                             |
 * | [data-map-list-item]    | 地図の下の一覧の 1 施設（map_facility_list.php）                       |
 * | [data-map-show-pin]     | 一覧の中の「地図で見る」ボタン（map_show_pin_button.php）              |
 * | [data-map-pin-summary]  | この場所                                                               |
 *
 * 【E チームへ：動き】
 * - ピンを選んだとき：
 *   1. ほかの施設の選択を解除し、そのピンと、同じ施設の [data-map-show-pin] の aria-pressed を true にする。
 *      同じ施設の [data-map-list-item] に data-map-selected を付ける。
 *   2. この場所に、ピンの data-map-pin（番号）・data-map-name・data-map-distance を textContent で入れ、
 *      リンクの href に data-map-detail-url を入れて、hidden を外す。値が空の項目は hidden にする。
 *   3. 一覧の同じ施設までスクロールし、フォーカスを移す。一覧に見つからないときは、この場所にフォーカスを移す。
 * - 一覧の「地図で見る」を押したとき：1 と 2 を行い、ピンが地図の外なら中に入るように動かす。
 *   フォーカスはボタンに残す。一覧の施設名のリンクは止めず、そのまま詳細へ移動させる。
 *   [data-map-show-pin] は、地図が使えるようになったら hidden を外す。
 * - 選択の解除：[data-map-deselect] を押したとき、選んでいるピンをもう一度選んだとき。
 *   aria-pressed を false に戻し、data-map-selected を外して、この場所を隠す。
 *   [data-map-deselect] を押したときは、選んでいたピンにフォーカスを戻す。
 * - 探し直した結果に、選んでいた施設がないとき・対応するピンが見つからないときも解除する（MAP-007「条件変更」「対応不整合」）。
 *   エラーで止めず、地図と一覧はそのまま使えるようにする。
 * - 選択は URL に残さない（C チーム決定事項 11）。
 *
 * 【E チームへ：見た目】
 * - ピン（[aria-pressed="true"]）、一覧（[data-map-selected]）、.map-pin-summary の選択中の見た目をそろえる。
 *   色だけでなく、枠や大きさでも分かるようにする。
 */
?>
<section class="map-pin-summary" aria-label="選んだお店" tabindex="-1" data-map-pin-summary hidden>
    <p class="map-pin-summary__name">
        <span class="map-pin-summary__number" data-map-summary-number></span>
        <span data-map-summary-name></span>
    </p>
    <p class="map-pin-summary__distance">
        中心から直線で<span data-map-summary-distance></span>
    </p>
    <p class="map-pin-summary__actions">
        <a
            class="map-pin-summary__link"
            data-map-summary-link
            data-map-link-keys="back[lat],back[lng],back[zoom]"
        >詳細を見る</a>
        <button type="button" class="map-pin-summary__deselect" data-map-deselect>選択を解除</button>
    </p>
</section>
