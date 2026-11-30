<?php
/*
 * 【このファイルは？】
 * 口コミ・専門家評価の一覧に表示するものがないときの表示。まだ投稿がない、絞り込みに一致しない、読み込めなかった、の
 * 3 つを分けて表示し、次の操作（投稿する・絞り込みを外す・もう一度読み込む）を出す。
 * 設計書 SCR-014 の RLS-009（口コミ 0 件表示）、RLS-002「エラー時」、SCR-004 の DTL-017「0 件時」にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\NoticeMessages;
use App\View\ReviewCategories;
use App\View\ReviewTabs;

/**
 * @var \App\View\AppView $this
 * @var string $type どちらの一覧か。expert（専門家評価）か general（一般口コミ）
 * @var bool|null $failed 口コミを読み込めなかったとき true（D チームから受け取る。RLS-002「エラー時」）
 * @var string|null $category 一般口コミで選んでいるカテゴリの値（例：owner）。省略したとき・null のときは、URL の category の値。
 *   選択肢にある値のときだけ「絞り込みに一致しない」の表示にする
 * @var array<string, string>|null $categories カテゴリの選択肢。review_category_filter.php に渡したものと同じにする。
 *   省略すると ReviewCategories::LABELS
 * @var string|null $post 投稿の案内の HTML（RLS-016・#353 の部品）。投稿できる利用者のときだけ渡す（RLS-009「投稿導線」）
 */

/*
 * 使い方（施設詳細の画面ファイル。SCR-004）：
 * 各タブのパネル（review_tab_panel.php）の中で、カードの一覧の代わりに置く。
 * 一般口コミでは、絞り込みの選択肢（review_category_filter.php）の下に置く（選択肢は 0 件のときも出したまま）。
 *
 *    <?php if ($reviews->isEmpty()) : ?>
 *        <?= $this->element('review_empty', [
 *            'type' => 'general',
 *            'failed' => $reviewsFailed ?? false,
 *            'post' => （投稿の案内の HTML。投稿できる利用者のときだけ）,
 *        ]) ?>
 *    <?php else : ?>
 *        （カードの一覧）
 *    <?php endif; ?>
 *
 * 【表示の分け方】（上から順に確かめる）
 * | 状態                                     | 表示                                     | 次の操作                       |
 * | 読み込めなかった（failed が true）       | 共通の文言 NoticeMessages::LOAD_FAILED   | もう一度読み込む（ページを読み直す） |
 * | 一般口コミで、カテゴリを選んでいる       | 「〇〇」の一般口コミはありません         | すべての一般口コミを見る       |
 * | まだ投稿がない                           | まだ〇〇はありません                     | 投稿の案内（post があるとき）  |
 *
 * ・読み込めなかったときは「ありません」と出さない。口コミがないと誤解させないため（RLS-009「完成条件」）。
 *   もう一度読み込むのは、閲覧なのでやり直してよい（SYS-008）。普通のリンクなので、JavaScript がなくても使える。
 * ・カテゴリの絞り込みは一般口コミだけなので、専門家評価では category を見ない。
 * ・投稿の案内は、設計書 RLS-009 では一般口コミが 0 件のときに出す。専門家評価の 0 件で専門家向けの案内を出すかは、
 *   #353（RLS-016「有識者」）で決める。出すときは、専門家評価でも post に渡せば表示する。
 */

if (!ReviewTabs::isValid($type ?? null)) {
    throw new InvalidArgumentException('口コミの 0 件の表示の type には、expert か general を指定してください。');
}
/** @var string $type */
$typeLabel = ReviewTabs::LABELS[$type];
$isFailed = isset($failed) && $failed === true;
$postHtml = isset($post) && is_string($post) && trim($post) !== '' ? $post : '';

$request = $this->getRequest();
$categoryLabels = isset($categories) && is_array($categories) && $categories !== []
    ? $categories : ReviewCategories::LABELS;
$categoryValue = isset($category) ? $category : $request->getQuery(ReviewCategories::QUERY_KEY);
$isFiltered = $type === ReviewTabs::GENERAL && ReviewCategories::isValid($categoryValue, $categoryLabels);

if ($isFailed) {
    $state = 'error';
} elseif ($isFiltered) {
    $state = 'filtered';
} else {
    $state = 'empty';
}

// もう一度読み込むリンク。今の URL（条件はそのまま）で、口コミ領域へ移動する。
$queryString = http_build_query($request->getQueryParams());
$reloadUrl = $request->getPath() . ($queryString !== '' ? '?' . $queryString : '') . '#reviews';

/*
 * E チームにお願いすること（見た目。RLS-009 の E の担当「空状態とエラー状態を区別できる表示」）：
 *   ・review-empty の 3 つの状態（review-empty--empty・--filtered・--error）を見分けられる見た目。
 *     エラーは、色だけでなくアイコンなどでも分かるようにする
 *   ・review-empty__message（主な文）、__hint（補足）、__actions（次の操作）の見た目
 */
?>
<div class="review-empty review-empty--<?= h($state) ?>" data-review-empty="<?= h($state) ?>">
    <?php if ($state === 'error') : ?>
        <p class="review-empty__message"><?= h($typeLabel) ?>を<?= h(NoticeMessages::LOAD_FAILED) ?></p>
        <div class="review-empty__actions">
            <a class="review-empty__action" href="<?= $this->Url->build($reloadUrl) ?>">もう一度読み込む</a>
        </div>
    <?php elseif ($state === 'filtered') : ?>
        <p class="review-empty__message">
            「<?= h($categoryLabels[$categoryValue]) ?>」の<?= h($typeLabel) ?>はありません。
        </p>
        <p class="review-empty__hint">絞り込みを外すと、ほかのカテゴリの<?= h($typeLabel) ?>も表示されます。</p>
        <div class="review-empty__actions">
            <a class="review-empty__action" href="<?= $this->Url->build(ReviewCategories::filterUrl($request, null)) ?>">
                すべての<?= h($typeLabel) ?>を見る
            </a>
        </div>
    <?php else : ?>
        <p class="review-empty__message">まだ<?= h($typeLabel) ?>はありません。</p>
        <?php if ($postHtml !== '') : ?>
            <p class="review-empty__hint">この施設を利用したことがあれば、最初の<?= h($typeLabel) ?>を投稿してみませんか。</p>
            <div class="review-empty__actions">
                <?= $postHtml ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
