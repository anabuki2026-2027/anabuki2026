<?php
/*
 * 【このファイルは？】
 * 地図検索の「はじめの検索範囲に戻す」リンク。検索条件はそのままで、地図の中心・拡大率・検索範囲を初期の状態へ戻す。
 * 設計書 SCR-003 の MAP-011（初期地点へ戻す）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 */

// 使い方：地図検索画面（templates/Pages/map.php）で、地図（map_canvas.php）の近くに 1 つだけ置く。
// 例：$this->element('map_reset_link')
//
// 地図の状態（中心・拡大率・検索範囲）を URL から外して、ページを開き直す。
// 初期の中心と検索範囲は、URL にこの 4 つがないときに、D チームが検索条件から決める（MAP-003）。
// 開き直すので、選んでいたピンと、現在地の使用も一緒に解除される（MAP-011「動作内容」）。
// 端末の現在地へ移動する機能ではない。「渋谷駅へ戻す」のような、デモ用の決まった地点も使わない。
$queryParams = $this->getRequest()->getQueryParams();
$resetQuery = array_diff_key($queryParams, array_flip(['lat', 'lng', 'zoom', 'range']));
$resetUrl = '/map' . ($resetQuery !== [] ? '?' . http_build_query($resetQuery) : '');

// 地域を選んでいるときは、その地域へ戻ることが分かる文言にする（MAP-011「本番表示」）。
$prefecture = $queryParams['prefecture'] ?? '';
$resetLabel = is_string($prefecture) && $prefecture !== '' ? 'この地域の検索範囲に戻す' : 'はじめの検索範囲に戻す';

// すでに初期の状態のときは、押しても変わらないので隠しておく。
$isInitial = count($resetQuery) === count($queryParams);

/*
 * 【E チームへ：動き】地図を動かしたとき・拡大率を変えたとき・現在地を使ったときに、[data-map-reset] の hidden を外す。
 * 押したときは、普通のリンクとして移動させる（止めない）。
 * 【E チームへ：見た目】.map-reset：モックにはない操作。「現在地を使う」の近くに、控えめに置く。
 */
?>
<p class="map-reset" data-map-reset <?= $isInitial ? 'hidden' : '' ?>>
    <a class="map-reset__link" href="<?= $this->Url->build($resetUrl) ?>"><?= h($resetLabel) ?></a>
</p>
