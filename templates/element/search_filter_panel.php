<?php
/*
 * 【このファイルは？】
 * 施設検索の絞り込みパネルの外わくと、狭い画面でパネルを開くボタン。選択中の絞り込み条件の数も表示する。
 * 設計書 SCR-002 の SRC-005（絞り込みパネルを開く）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string $content 絞り込みの入力欄（SRC-006〜SRC-012）の HTML。そのまま表示するので、値は呼び出す側で h() で囲んでおく
 * @var string|null $headerActions パネルの見出しの横に置く操作の HTML（SRC-013「すべて解除」）
 * @var string|null $footerActions パネルの一番下に置く操作の HTML（SRC-014「結果を見る」）
 * @var array<string, mixed>|null $filters D チームが確かめた検索条件。条件の数を数えるのに使う。
 *   省略すると、URL の条件をそのまま数える（正しくない値も数えてしまうので、本番では渡す）
 */

/*
 * 使い方（施設検索・検索結果画面のファイル。SCR-002。1 ページに 1 つだけ置く）：
 *
 *    <form method="get" action="<?= $this->Url->build('/search') ?>">
 *        （キーワード検索（SRC-003））
 *        <?= $this->element('search_filter_panel', [
 *            'content' => $this->fetch('searchFilterFields'),
 *            'filters' => $filters ?? null,
 *        ]) ?>
 *    </form>
 *
 * ・パネルと <dialog> を同じフォームの中に置くと、パネルを開いているときも、キーワードと絞り込みが一緒に送られる。
 *   フォームの中にフォームは置けないので、content などの中に <form> を書かない。
 * ・content の中に autofocus を付けない（パネルを開いていなくても、ページを開いたときにフォーカスが移ってしまう）。
 */

$content = isset($content) && is_string($content) ? $content : '';
if (trim($content) === '') {
    throw new InvalidArgumentException('絞り込みパネルの入力欄（content）を指定してください。');
}
$headerActions = isset($headerActions) && is_string($headerActions) ? $headerActions : '';
$footerActions = isset($footerActions) && is_string($footerActions) ? $footerActions : '';
$filters = isset($filters) && is_array($filters) ? $filters : $this->getRequest()->getQueryParams();

// 選択中の絞り込み条件の数（SRC-005「条件件数」）。選んだ値 1 つを 1 件と数える（例：カフェと公園なら 2 件）。
// キーワード（q）・並び順（sort）・ページ（page）は、絞り込みではないので数えない。
// 名前は templates/element/search_view_switch.php と同じ（conditions と favorites は仮。D チームと決まったら書きかえる）。
$filterCount = 0;
foreach (['prefecture', 'categories', 'sizes', 'conditions', 'access'] as $filterKey) {
    $filterValues = array_filter(
        (array)($filters[$filterKey] ?? []),
        fn(mixed $value): bool => is_scalar($value) && trim((string)$value) !== '',
    );
    $filterCount += count(array_unique(array_map(strval(...), $filterValues)));
}
foreach (['openNow', 'favorites'] as $filterKey) {
    // チェックを付けたときだけ 1 になる条件。
    $filterCount += in_array($filters[$filterKey] ?? null, ['1', 1, true], true) ? 1 : 0;
}

/*
 * 【E チームへ：動き】パネルの中身（data-search-filter-panel）は 1 つだけで、置き場所を変えて使う。
 *
 * JavaScript がないとき：開くボタンは hidden のまま、パネルはいつもページの中に出る（どの画面幅でも絞り込める）。
 *
 * 1. 画面幅が 1200px 以上：開くボタンを hidden にし、パネルを data-search-filter-home の中に置く（検索結果の横に出す）。
 *    1200px 未満：開くボタンの hidden を外し、data-search-filter-home に hidden を付ける。
 *    1200px は、C チーム決定事項 3 の「PC」の幅に合わせた案。
 * 2. 開く（data-search-filter-open を押す）：パネルを data-search-filter-slot の中へ移してから、
 *    <dialog> を showModal() で開き、ボタンの aria-expanded を true にする。
 *    背面の操作の抑止・フォーカスの移動（最初の操作の「閉じる」へ）・Escape キーは、ブラウザーが行う。
 *    背面のスクロールは止める。
 * 3. 閉じる：data-search-filter-close、背景、Escape キー。closedby="any" に対応していないブラウザーでは、
 *    <dialog> の四角の外を押したら close() する。
 *    閉じたら（close イベント）、パネルを data-search-filter-home へもどし、aria-expanded を false にする。
 *    フォーカスは、ブラウザーが開くボタンへもどす。選びかけの条件は消さない（送るまで検索結果は変わらない）。
 * 4. 開いたまま 1200px 以上になったとき（画面の回転など）：閉じて 1 の形にする。開くボタンが消えるので、
 *    フォーカスは、パネルの中でフォーカスがあった入力欄（なければパネルの見出し）へ移す。
 * 5. 条件を選び直したとき（change イベント）：パネルの中の、チェックの付いた欄と、値が空でない <select> を数え、
 *    data-search-filter-count の文字を「3 件選択中」の形に書きかえる。0 件なら空にして hidden を付ける。
 *
 * 【E チームへ：見た目（モック 02-search-list.png の SRC-005 の赤枠と、mobile/02-search-list.png）】
 * - .search-filter__open（開くボタン）と .search-filter__open-icon・.search-filter__icon（絞り込みの絵。読み上げない）
 * - .search-filter__panel（パネルの箱）、.search-filter__header（見出しと「すべて解除」の行）、
 *   .search-filter__body（入力欄。画面に収まらないときは、ここだけをスクロールさせる）、.search-filter__footer
 * - .search-filter__count（件数）、.search-filter__dialog（狭い画面のパネル。背景は ::backdrop）、.search-filter__close
 */
$countText = $filterCount > 0 ? $filterCount . ' 件選択中' : '';
?>
<div class="search-filter">
    <button
        type="button"
        class="search-filter__open"
        aria-haspopup="dialog"
        aria-controls="search-filter-dialog"
        aria-expanded="false"
        data-search-filter-open
        hidden
    >
        <span class="search-filter__open-icon" aria-hidden="true"></span>
        <span class="search-filter__open-label">絞り込み</span>
        <span
            class="search-filter__count"
            data-search-filter-count
            <?= $filterCount === 0 ? 'hidden' : '' ?>
        ><?= h($countText) ?></span>
    </button>

    <div class="search-filter__home" data-search-filter-home>
        <section class="search-filter__panel" aria-labelledby="search-filter-title" data-search-filter-panel>
            <div class="search-filter__header">
                <h2 class="search-filter__title" id="search-filter-title" tabindex="-1">
                    <span class="search-filter__icon" aria-hidden="true"></span>
                    絞り込み
                </h2>
                <span
                    class="search-filter__count"
                    data-search-filter-count
                    <?= $filterCount === 0 ? 'hidden' : '' ?>
                ><?= h($countText) ?></span>
                <?= $headerActions ?>
            </div>
            <div class="search-filter__body">
                <?= $content ?>
            </div>
            <?php if ($footerActions !== '') : ?>
                <div class="search-filter__footer">
                    <?= $footerActions ?>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <?php // 狭い画面で開くパネルの外わく。開いている間だけ、上のパネルを data-search-filter-slot の中へ移す。 ?>
    <dialog
        class="search-filter__dialog"
        id="search-filter-dialog"
        aria-label="絞り込み"
        closedby="any"
        data-search-filter-dialog
    >
        <button type="button" class="search-filter__close" data-search-filter-close>閉じる</button>
        <div class="search-filter__slot" data-search-filter-slot></div>
    </dialog>
</div>
