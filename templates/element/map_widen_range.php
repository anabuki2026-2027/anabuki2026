<?php
/*
 * 【このファイルは？】
 * 地図検索の「検索範囲を〇km に広げる」リンク。中心と検索条件はそのままで、検索範囲を 1 段階広げて探し直す。
 * 設計書 SCR-003 の MAP-010（検索範囲を広げる）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\MapRange;
use App\View\MapUrl;

/**
 * @var \App\View\AppView $this
 * @var int $range 今の検索範囲（km。D チームが確かめた値）
 * @var int $total 今の範囲の総件数
 * @var int|null $nextCount 1 段階広げると増える件数（B チームが取得する）。分からないときは null
 */

// 使い方：map_results.php の中で読み込む。件数で出すかどうかが変わるので、結果と一緒に入れかえる。
$nextRange = MapRange::next($range);
if ($nextRange === null || !MapRange::canWiden($range, $total, $nextCount)) {
    return;
}

// 今の条件のうち、検索範囲だけをかえる。中心（lat・lng）は残す。
// 拡大率（zoom）は外す（広げた範囲が、地図に入る大きさで表示し直すため）。
$widenQuery = ['range' => (string)$nextRange] + $this->getRequest()->getQueryParams();
unset($widenQuery['zoom']);

/*
 * 【E チームへ：動き】
 * 普通のリンクなので、JavaScript がなくても使える。URL と履歴も、ページの移動で更新される。
 * 現在地を使っている間だけは、移動すると現在地が外れてしまうので、移動を止めて次のようにする。
 * 1. [data-map-location-form] の action を、このリンクの href に置きかえる。
 * 2. 今の現在地を lat・lng に入れて、もう一度送る（map_current_location.php の決まりと同じ）。
 * 3. 結果が届いたら、URL をこのリンクの href にし（pushState）、地図の円を data-map-widen（km）に変える。
 *    href に lat・lng が残っているときは外す（座標を URL に残さないため）。
 *
 * 【E チームへ：見た目】.map-widen：モック 03-search-map.png の地図の右下の「30km に広げる」。
 */
?>
<p class="map-widen">
    <a
        class="map-widen__link"
        href="<?= $this->Url->build(MapUrl::build($widenQuery)) ?>"
        data-map-link-keys="lat,lng"
        data-map-widen="<?= h((string)$nextRange) ?>"
    >検索範囲を<?= h((string)$nextRange) ?>kmに広げる</a>
</p>
