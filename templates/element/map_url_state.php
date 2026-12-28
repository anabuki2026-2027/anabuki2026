<?php
/*
 * 【このファイルは？】
 * 地図の状態（中心・拡大率・検索範囲）を URL に残すための目印と、ブラウザーの履歴の決まり。画面には何も見えない。
 * 設計書 SCR-003 の MAP-014（地図状態のURL管理）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\MapUrl;

/**
 * @var \App\View\AppView $this
 */

// 使い方：地図検索画面（templates/Pages/map.php）に 1 つだけ置く。
// 例：$this->element('map_url_state')
// 値の決まり（けた数、許可する範囲、外す条件）は src/View/MapUrl.php にまとめている。
$currentUrl = MapUrl::build($this->getRequest()->getQueryParams());

/*
 * 【E チームへ：動き】JavaScript がなくても、リンクでの移動・再読み込み・共有・戻る操作は、URL だけで元に戻る。
 *
 * 1. 開いたとき：今の URL が data-map-url と違えば、data-map-url に上書きする（replaceState）。
 *    細かすぎる座標や正しくない値を、履歴と共有する URL に残さないため。
 * 2. 利用者が地図を動かした・拡大率を変えたとき：動きが止まってから、URL の lat・lng・zoom だけを上書きする
 *    （replaceState。履歴は増やさない）。lat・lng は data-map-decimals のけた数に丸め、zoom は整数にして
 *    data-map-zoom-min～data-map-zoom-max に収める。最初に地図を出したときの動きでは、付けない。
 * 3. 検索範囲・絞り込み・表示の切り替えは、普通のリンクやフォームで移動する（履歴が 1 つ増え、戻る操作で元に戻る）。
 *    移動せずに中身だけ入れかえるときは、結果が届いてから pushState で増やす。失敗したら URL は変えない。
 * 4. 戻る・進む（popstate）：その URL でページを読み直す。前の結果を、今の条件の結果と誤解させないため。
 * 5. 現在地を使っている間：URL から lat・lng・zoom を消し（replaceState）、地図を動かしても付けない。
 *    そのまま URL を共有しても、現在地は相手に伝わらない（MAP-014「共有時」）。履歴の state にも座標を入れない。
 * 6. ピンを選んでも、URL は変えない。
 *
 * 【リンクも同じ状態にする】2 と 5 で URL を変えたとき、[data-map-link-keys] のあるリンクの href も書きかえる。
 * data-map-link-keys は、href の中の条件の名前を「,」で区切ったもの（例：back[lat],back[lng],back[zoom]）。
 * 名前ごとに、今の URL の同じ条件（lat・lng・zoom）の値を入れ、URL にない条件は href からも消す。
 * 一覧が入れかわったとき・選んだお店の概要にリンクを入れたときも、同じように書きかえる。
 * こうすると、地図を動かしたあとに施設詳細へ移っても、「検索結果に戻る」で同じ場所へ戻れる。
 */
?>
<div
    data-map-url-state
    data-map-url="<?= $this->Url->build($currentUrl) ?>"
    data-map-decimals="<?= h((string)MapUrl::DECIMALS) ?>"
    data-map-zoom-min="<?= h((string)MapUrl::ZOOM_MIN) ?>"
    data-map-zoom-max="<?= h((string)MapUrl::ZOOM_MAX) ?>"
    hidden
></div>
