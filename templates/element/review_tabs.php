<?php
/*
 * 【このファイルは？】
 * 施設詳細の口コミ・評価の領域の、評価の種類のタブ（専門家評価・一般口コミ）。各タブに公開件数を出し、
 * 選んだタブを URL（?tab=）に残して、共有・再読み込みでも同じタブを開く。
 * 設計書 SCR-004 の DTL-015（評価種別タブ切替）と、SCR-014 の RLS-007（口コミ種別タブ切り替え）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\ReviewTabs;

/**
 * @var \App\View\AppView $this
 * @var array<string, int>|null $counts タブごとの公開件数（例：['expert' => 2, 'general' => 4]）。
 *   省略したタブには件数を出さない（DTL-015「件数」）
 * @var string|null $active 開いているタブ（expert か general）。D チームの $activeTab を渡す。
 *   省略すると、URL の tab の値と件数から決める（ReviewTabs::resolveActive()。C チーム決定事項 9）
 * @var string|null $current active と同じ（DTL-015 で作ったときの名前。どちらを使ってもよい）
 * @var array<string, string|null>|null $panels タブごとの中身の HTML（口コミのカードの一覧など）。
 *   渡すと、タブの下に中身の区切り（role="tabpanel"）も、この部品が出す（下の「使い方 1」）。
 *   そのまま表示するので、値は呼び出す側で h() で囲んでおく。用意していないタブは null にする
 */

/*
 * 使い方は 2 通りある。
 *
 * 1. タブと中身を、この部品でまとめて出す（DTL-015 で作った形）
 *
 *    <?= $this->element('review_tabs', [
 *        'counts' => ['expert' => $expertCount, 'general' => $generalCount],
 *        'panels' => ['expert' => $this->fetch('expertReviews'), 'general' => $this->fetch('generalReviews')],
 *    ]) ?>
 *
 * 2. タブと中身を、口コミセクション（review_section.php）の別の場所に置く（RLS-007 で作った形）
 *    中身は、タブの数だけ review_tab_panel.php で作る（タブとパネルは id で結び付いているので、必ず両方置く）。
 *
 *    <?= $this->element('review_section', [
 *        'tabs' => $this->element('review_tabs', [
 *            'active' => $activeTab,
 *            'counts' => ['expert' => $expertCount, 'general' => $generalCount],
 *        ]),
 *        'list' => $this->element('review_tab_panel', [
 *            'type' => 'expert', 'active' => $activeTab, 'content' => （専門家評価の一覧の HTML）,
 *        ]) . $this->element('review_tab_panel', [
 *            'type' => 'general', 'active' => $activeTab, 'content' => （一般口コミの一覧の HTML）,
 *        ]),
 *    ]) ?>
 *
 * 変数の名前（$expertCount など）は仮。D チームと決まったら、呼び出す側で合わせる。
 * 抜粋（各タブ 3 件。C チーム決定事項 8）のときは、両方のタブの中身を渡す。選んでいないタブの中身は隠しておき、
 * JavaScript が動くときは、画面を読み込み直さずに切り替える。
 *
 * 【タブの切り替え方】（チーム横断 提案事項「タブ切替は普通のリンク」）
 * ・タブは普通のリンク（?tab=general#reviews など）。JavaScript がなくても、押すとページを読み直して、選んだタブを開く。
 *   URL に tab が残るので、共有・再読み込みでも同じタブを開ける（DTL-015「URL」、RLS-007「条件保持」）。
 *   #reviews は、読み込み直したあとに口コミの領域を表示するための目印（facility_reviews.php。DTL-020）。
 * ・リンクには、今の URL の条件をそのまま残し、タブに関係する条件だけをかえる
 *   （「検索結果に戻る」（back_to_search.php）の back[...] などを消さないため）。
 *   - tab：選んだタブにする
 *   - reviews（全件表示）と page（ページ）：タブごとに件数が違うので外して、最初の状態にもどす
 *   - category（一般口コミの投稿者の区分）：残す（RLS-008「タブ切り替え後も同一画面内では選択状態を保持する」）
 */

$tabCounts = isset($counts) && is_array($counts) ? $counts : [];
$countOf = function (string $type) use ($tabCounts): ?int {
    $count = $tabCounts[$type] ?? null;

    return is_int($count) && $count >= 0 ? $count : null;
};

// 開いているタブ。active（または current）で指定がなければ、URL の tab と件数から決める（C チーム決定事項 9）。
// 許可していない値（例：?tab=abc）は、指定がないものとして扱う。
$request = $this->getRequest();
$activeValue = $active ?? $current ?? null;
if (!ReviewTabs::isValid($activeValue)) {
    $activeValue = ReviewTabs::resolveActive(
        $request->getQuery(ReviewTabs::QUERY_KEY),
        $countOf(ReviewTabs::EXPERT) ?? 0,
        $countOf(ReviewTabs::GENERAL) ?? 0,
    );
}
/** @var string $activeValue */

// 中身を渡されたとき（使い方 1）は、そのタブの中身の区切りを、この部品が出す。
// 渡されていないとき（使い方 2）は、どのタブの中身も review_tab_panel.php で別に置かれるものとする。
$hasPanelsParam = isset($panels) && is_array($panels);
$panelHtml = [];
foreach (array_keys(ReviewTabs::LABELS) as $type) {
    $value = $hasPanelsParam ? ($panels[$type] ?? null) : null;
    $panelHtml[$type] = is_string($value) ? $value : null;
}

// タブのリンク先。今の URL の条件から tab・reviews・page を外し、選んだタブの tab を付ける。
$baseQuery = $request->getQueryParams();
unset($baseQuery[ReviewTabs::QUERY_KEY], $baseQuery['reviews'], $baseQuery['page']);

$tabs = [];
foreach (ReviewTabs::LABELS as $type => $label) {
    $query = $baseQuery + [ReviewTabs::QUERY_KEY => $type];
    $tabs[$type] = [
        'label' => $label,
        'url' => $request->getPath() . '?' . http_build_query($query) . '#reviews',
        'count' => $countOf($type),
        // 中身の区切りがあるタブだけ、aria-controls で結び付ける
        'hasPanel' => !$hasPanelsParam || $panelHtml[$type] !== null,
    ];
}

/*
 * HTML は、WAI-ARIA のタブの形（tablist・tab・tabpanel）にしている。読み上げソフトでは
 * 「専門家評価 タブ 選択中 1/2」のように読まれ、どのタブを開いているかが分かる（RLS-007「アクセシビリティ」）。
 * タブと中身の id は ReviewTabs::tabId()・panelId()（review-tab-expert・review-panel-expert など）。
 *
 * 【E チームへ：タブの動き（JavaScript）】（DTL-015「キーボード」、RLS-007 の E の担当）
 * - 最初に、選ばれていないタブ（aria-selected="false"）に tabindex="-1" を付ける。
 *   Tab キーでは選択中のタブにだけ止まり、タブの間は矢印キーで移動するようにするため。
 *   （JavaScript がないときは、どちらのタブにも Tab キーで移動できるよう、HTML には tabindex を付けていない）
 * - [data-review-tabs] の中の role="tab" を、矢印キー（←→。端では反対の端へ回る）、Home、End で移動し、移動と同時に切り替える
 *   （中身は最初から HTML にあり、切り替えに時間がかからないため）。
 * - タブを選んだら（リンクの移動を止めて）、aria-selected と tabindex を付けかえ、aria-controls の id の区切り
 *   （role="tabpanel"、data-review-panel）の hidden を付けかえる。区切りは、この部品の中（使い方 1）にも、
 *   外（使い方 2）にもあるので、場所ではなく aria-controls の id で探す。
 * - URL は history.replaceState() で、押したタブのリンク先（href）にする（共有・再読み込みで同じタブを開くため。
 *   タブを切り替えるたびに「戻る」の履歴が増えないよう、push ではなく replace にする）。
 * - aria-controls がないタブ（中身を渡していないタブ）は、切り替えずに、リンクのとおり読み込み直す。
 *
 * 【E チームへ：見た目】
 * - .review-tabs__tab[aria-selected="true"]：選んでいるタブ。モック 04-detail.png の「有識者（2）」の見た目。
 *   選択中は色だけでなく、太さや下線などでも分かるようにする。
 * - .review-tabs__count：件数。
 * - フォーカスの枠が見えるようにする。スマートフォンでも押しやすい大きさ（SCR-014「4. レスポンシブ表示」）。
 */
?>
<div class="review-tabs" data-review-tabs>
    <div class="review-tabs__list" role="tablist" aria-label="評価の種類">
        <?php foreach ($tabs as $type => $tab) : ?>
            <a
                class="review-tabs__tab review-tabs__tab--<?= h($type) ?>"
                id="<?= h(ReviewTabs::tabId($type)) ?>"
                href="<?= $this->Url->build($tab['url']) ?>"
                role="tab"
                aria-selected="<?= $type === $activeValue ? 'true' : 'false' ?>"
                <?= $tab['hasPanel'] ? 'aria-controls="' . h(ReviewTabs::panelId($type)) . '"' : '' ?>
                data-review-tab="<?= h($type) ?>"
            >
                <span class="review-tabs__label"><?= h($tab['label']) ?></span>
                <?php if ($tab['count'] !== null) : ?>
                    <span class="review-tabs__count">（<?= h($tab['count']) ?>件）</span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>
    <?php if ($hasPanelsParam) : ?>
        <?php foreach ($panelHtml as $type => $html) : ?>
            <?php if ($html !== null) : ?>
                <?= $this->element('review_tab_panel', ['type' => $type, 'active' => $activeValue, 'content' => $html]) ?>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
