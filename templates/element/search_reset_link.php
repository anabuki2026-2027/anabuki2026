<?php
/*
 * 【このファイルは？】
 * 施設検索の「すべて解除」リンク。キーワード・絞り込み・並び順・ページをすべて外して、最初の検索結果へ戻す。
 * 設計書 SCR-002 の SRC-013（すべて解除）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 */

/*
 * 使い方（施設検索・検索結果画面のファイル。SCR-002）：絞り込みパネルの見出しの横に置く。
 *
 *    <?= $this->element('search_filter_panel', [
 *        'content' => $this->fetch('searchFilterFields'),
 *        'headerActions' => $this->element('search_reset_link'),
 *    ]) ?>
 *
 * ・条件を何も付けない /search を開き直すので、URL の条件はすべて消える（SRC-013「URL」）。
 *   並び順とページの初期値は、URL に条件がないときに D チームが決める。
 * ・フォームの reset ボタンは使わない。reset は「ページを開いたときの状態」に戻すだけで、URL の条件は消えないため。
 * ・いつも出す。URL に条件がなくても、選びかけでまだ送っていない条件を消すために使えるようにする。
 * ・キーワードと並び順も消えることが読み上げでも伝わるように、名前を「検索条件をすべて解除」にしている。
 */

// 初期の検索結果の URL。search_view_switch.php の「リスト」と同じ（ルートが変わったら一緒に書きかえる）。
$resetUrl = '/search';

/*
 * 【E チームへ：動き】普通のリンクとして移動させる（止めない）。狭い画面でパネルを開いているときも同じで、
 * 移動した先のページではパネルは閉じている。
 * 【E チームへ：見た目】.search-reset：モック 02-search-list.png の SRC-013 の赤枠（絞り込みパネルの見出しの右側）。
 */
?>
<a class="search-reset" href="<?= $this->Url->build($resetUrl) ?>" aria-label="検索条件をすべて解除">すべて解除</a>
