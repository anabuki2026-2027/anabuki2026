<?php
/*
 * 【このファイルは？】
 * 施設検索・検索結果画面の上部に、見出し「お店を探す」と、何をどうやって探せるかの短い説明を表示する。
 * 設計書 SCR-002 の SRC-001（画面見出し）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 */

/*
 * 使い方（施設検索・検索結果画面のファイル。SCR-002。画面の一番上、表示切り替え（SRC-002）の前に 1 つだけ置く）：
 *
 *    <?php $this->assign('navCurrent', 'search'); ?>
 *    <?= $this->element('search_guide') ?>
 *    <?= $this->element('search_view_switch', ['current' => 'list']) ?>
 *
 * ・いつも表示する（SRC-001「表示条件」）。検索結果が 0 件のときや、検索に失敗したときも出す。
 *
 * 【文】
 * ・モック 02-search-list.png の説明「休業中のお店は表示されません。条件を変えると、すぐに結果が変わります。」は使っていない。
 *   休業中の施設は「休業中」の印を付けて検索に出す案で（チーム横断 提案事項「施設の状態」）、
 *   キーワードは検索ボタンか Enter キーで検索する（SRC-003「検索実行」）ため、実際の動きと合わなくなる。
 *   代わりに、SRC-001「表示内容」のとおり、検索対象と検索方法の説明にした。
 */

/*
 * E チームにお願いすること（見た目。モック 02-search-list.png の SRC-001 の赤枠）：
 *   ・search-guide（見出しと説明の全体。PC では、右側に表示切り替え（view-switch）が並ぶ）
 *   ・search-guide__eyebrow（「FIND YOUR NEXT PLACE」の小さい文字）、search-guide__title（「お店を探す」の大きい見出し）
 *   ・search-guide__lead（検索対象と検索方法の説明。スマートフォンでは折り返して、全文を表示する）
 */
?>
<div class="search-guide">
    <p class="search-guide__eyebrow" lang="en">FIND YOUR NEXT PLACE</p>
    <h1 class="search-guide__title">お店を探す</h1>
    <p class="search-guide__lead">
        愛犬と一緒に行けるお店や施設を、店名などのキーワードと、エリアやカテゴリなどの条件で探せます。
    </p>
</div>
