<?php
/*
 * 【このファイルは？】
 * 施設詳細の口コミ・評価の領域の上部にある、評価の種類のタブ（専門家評価・一般口コミ）と、その中身の区切り。
 * 各タブに公開件数を出し、選んだタブを URL（?tab=）に残す。設計書 SCR-004 の DTL-015 にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var array<string, int> $counts タブごとの公開件数。例：['expert' => 2, 'general' => 4]
 * @var array<string, string|null> $panels タブごとの中身の HTML（口コミのカードの一覧など）。
 *   例：['expert' => $this->fetch('expertReviews'), 'general' => $this->fetch('generalReviews')]
 *   そのまま表示するので、値は呼び出す側で h() で囲んでおく。用意していないタブは null にする
 * @var string|null $current 最初に選ぶタブ（expert か general）。省略すると、URL の tab の値と件数から決める
 */

// 使い方：施設詳細の画面ファイル（templates/Facilities/view.php の予定）の、口コミ・評価の領域の上部で読み込む。
// 例：$this->element('review_tabs', [
//         'counts' => ['expert' => $expertCount, 'general' => $generalCount],
//         'panels' => ['expert' => $this->fetch('expertReviews'), 'general' => $this->fetch('generalReviews')],
//     ])
// 変数の名前（$expertCount など）は仮。D チームと決まったら、呼び出す側で合わせる。
// 抜粋（各タブ 3 件。C チーム決定事項 8）のときは、両方のタブの中身を渡す。選んでいないタブの中身は隠しておき、
// JavaScript が動くときは、画面を読み込み直さずに切り替える。

// タブの順番と名前（C チーム決定事項 9：順番は「専門家評価」「一般口コミ」。名前は DTL-015 にそろえる）。
// キーは URL の tab の値（チーム横断_提案事項の URL の条件名「口コミ：tab」。値の例 expert、general）。
$tabLabels = [
    'expert' => '専門家評価',
    'general' => '一般口コミ',
];

$countList = [];
foreach (array_keys($tabLabels) as $tabKey) {
    $countValue = isset($counts) && is_array($counts) ? ($counts[$tabKey] ?? 0) : 0;
    $countList[$tabKey] = is_int($countValue) && $countValue > 0 ? $countValue : 0;
}
$panelList = [];
foreach (array_keys($tabLabels) as $tabKey) {
    $panelValue = isset($panels) && is_array($panels) ? ($panels[$tabKey] ?? null) : null;
    $panelList[$tabKey] = is_string($panelValue) ? $panelValue : null;
}

// 最初に選ぶタブを決める（C チーム決定事項 9「最初のタブ」）。
// 1. 呼び出す側（D チームの Controller など）が current で指定していれば、それにする。
// 2. URL の tab が expert か general なら、それにする（DTL-015「URL」：共有・再読み込みで復元する）。
// 3. 指定がなければ専門家評価。ただし専門家評価が 0 件で、一般口コミが 1 件以上なら一般口コミにする。
// 許可していない値（例：?tab=abc）は、指定がないものとして扱う。
$selected = isset($current) && is_string($current) ? $current : $this->getRequest()->getQuery('tab');
if (!is_string($selected) || !isset($tabLabels[$selected])) {
    $selected = $countList['expert'] === 0 && $countList['general'] > 0 ? 'general' : 'expert';
}

// タブのリンク先。今の URL の条件は残し、タブ・全件表示・ページ・投稿者の区分の条件だけを付けかえる。
// （「検索結果に戻る」（back_to_search.php）の back[...] などを消さないため）
// 全件表示（reviews=all）とページ（page）、投稿者の区分（category。一般口コミの中だけで使う）は、
// タブを変えたら最初の状態にもどす。#reviews は、読み込み直したあとに口コミの領域を表示するための目印（DTL-020）。
$keptQuery = $this->getRequest()->getQueryParams();
unset($keptQuery['tab'], $keptQuery['reviews'], $keptQuery['page'], $keptQuery['category']);

/*
 * 【E チームへ：タブの動き（JavaScript）】
 * JavaScript がないときは、タブは普通のリンクとして動く（押すと ?tab= を付けて読み込み直す。チーム横断_提案事項
 * 「画面内通信の対象」でタブ切替は普通のリンク）。JavaScript があるときは、次のようにお願いする（DTL-015「キーボード」）。
 * - [data-review-tabs] の中の role="tab" を、矢印キー（←→）、Home、End で移動できるようにする。
 *   選んでいるタブだけ tabindex="0"、ほかは tabindex="-1" にする（JavaScript がないときは、どれも Tab キーで移れるよう、
 *   tabindex を付けていない）。
 * - タブを選んだら、aria-selected を付けかえ、aria-controls の区切り（role="tabpanel"）の hidden を付けかえる。
 *   URL も、そのタブの a の href にかえる（history.replaceState など。履歴に残すかは E と C で相談）。
 * - aria-controls がないタブ（中身を渡していないタブ）は、切り替えずに、リンクのとおり読み込み直す。
 *
 * 【E チームへ：見た目】
 * - .review-tabs__tab[aria-selected="true"]：選んでいるタブ。モック 04-detail.png の「有識者（2）」の見た目。
 * - .review-tabs__count：件数。
 * - フォーカスの枠が見えるようにする。
 */
?>
<div class="review-tabs" data-review-tabs>
    <div class="review-tabs__list" role="tablist" aria-label="評価の種類">
        <?php foreach ($tabLabels as $tabKey => $tabLabel) : ?>
            <?php
            $tabHref = '?' . http_build_query(['tab' => $tabKey] + $keptQuery) . '#reviews';
            $hasPanel = $panelList[$tabKey] !== null;
            ?>
            <a
                class="review-tabs__tab review-tabs__tab--<?= h($tabKey) ?>"
                id="review-tab-<?= h($tabKey) ?>"
                href="<?= h($tabHref) ?>"
                role="tab"
                aria-selected="<?= $tabKey === $selected ? 'true' : 'false' ?>"
                <?= $hasPanel ? 'aria-controls="review-panel-' . h($tabKey) . '"' : '' ?>
            >
                <span class="review-tabs__label"><?= h($tabLabel) ?></span>
                <span class="review-tabs__count">（<?= h((string)$countList[$tabKey]) ?>件）</span>
            </a>
        <?php endforeach; ?>
    </div>
    <?php foreach ($tabLabels as $tabKey => $tabLabel) : ?>
        <?php if ($panelList[$tabKey] !== null) : ?>
            <div
                class="review-tabs__panel review-tabs__panel--<?= h($tabKey) ?>"
                id="review-panel-<?= h($tabKey) ?>"
                role="tabpanel"
                aria-labelledby="review-tab-<?= h($tabKey) ?>"
                tabindex="0"
                <?= $tabKey === $selected ? '' : 'hidden' ?>
            >
                <?= $panelList[$tabKey] ?>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
