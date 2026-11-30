<?php
/*
 * 【このファイルは？】
 * 口コミ領域のタブ 1 つ分の一覧（パネル）を囲む部品。開いていないタブのパネルは隠しておく。
 * 設計書 SCR-014 の RLS-007（口コミ種別タブ切り替え）の「一覧切替」にあたる。タブは review_tabs.php。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\ReviewTabs;

/**
 * @var \App\View\AppView $this
 * @var string $type このパネルのタブ。expert（専門家評価）か general（一般口コミ）
 * @var string $active 開いているタブ。review_tabs.php に渡す値と同じにする
 * @var string|null $content パネルの中身の HTML（カテゴリの絞り込み、カード、0 件の表示など。RLS-008〜011）。
 *   そのまま表示するので、利用者の入力した文字は、中身を作る部品の側で h() で囲んでおく
 */

/*
 * 使い方は review_tabs.php を見る。タブの数だけ、タブと同じ順番で置く。
 *
 * 開いていないタブのパネルにも、中身を入れておく。E チームの JavaScript が、ページを読み直さずに
 * hidden を付けかえて切り替えるため。JavaScript がないときは、タブのリンクでページを読み直して開く。
 */

if (!ReviewTabs::isValid($type ?? null)) {
    throw new InvalidArgumentException('口コミのパネルの type には、expert か general を指定してください。');
}
if (!ReviewTabs::isValid($active ?? null)) {
    throw new InvalidArgumentException('口コミのパネルの active には、expert か general を指定してください。');
}
/** @var string $type */
$contentHtml = isset($content) && is_string($content) ? $content : '';
?>
<div
    class="review-tabs__panel"
    id="<?= h(ReviewTabs::panelId($type)) ?>"
    role="tabpanel"
    aria-labelledby="<?= h(ReviewTabs::tabId($type)) ?>"
    data-review-panel="<?= h($type) ?>"
    <?= $type === $active ? '' : 'hidden' ?>
>
    <?= $contentHtml ?>
</div>
