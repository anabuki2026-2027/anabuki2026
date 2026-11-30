<?php
/*
 * 【このファイルは？】
 * 口コミ領域のタブ（「専門家評価」「一般口コミ」）。選んだタブを URL（?tab=）に残し、共有・再読み込みでも同じタブを開く。
 * 設計書 SCR-014 の RLS-007（口コミ種別タブ切り替え）と、SCR-004 の DTL-015（評価種別タブ切替）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\ReviewTabs;

/**
 * @var \App\View\AppView $this
 * @var string $active 開いているタブ。expert か general（D チームの $activeTab。ReviewTabs::resolveActive() で決める）
 * @var array<string, int>|null $counts タブに出す公開件数（例：['expert' => 2, 'general' => 4]）。
 *   省略したタブには件数を出さない（DTL-015「件数」）
 */

/*
 * 使い方（施設詳細の画面ファイル。SCR-004）：
 * 口コミセクション（review_section.php）の tabs に、この部品を渡す。
 * list には、タブの数だけ review_tab_panel.php を、同じ順番で渡す（タブとパネルは id で結び付いているため、必ず両方置く）。
 *
 *    <?php $activeTab = $activeTab ?? ReviewTabs::resolveActive(
 *        $this->getRequest()->getQuery('tab'), $reviewSummary['expert']['count'], $reviewSummary['general']['count']
 *    ); ?>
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
 * 【タブの切り替え方】（チーム横断 提案事項「タブ切替は普通のリンク」）
 * ・タブは普通のリンク（?tab=general#reviews など）。JavaScript がなくても、押すとページを読み直して、選んだタブを開く。
 *   URL に tab が残るので、共有・再読み込みでも同じタブを開ける（RLS-007「条件保持」）。
 * ・E チームの JavaScript があるときは、ページを読み直さずに、その場でパネルを切り替える（下の「E チームにお願いすること」）。
 * ・リンクには、今の URL の条件をそのまま残し、tab だけをかえる。
 *   一般口コミのカテゴリ（category）はタブを切り替えても残す（RLS-008「条件保持」）。
 *   ページ（page）は、タブごとに件数が違うので外す（1 ページ目に戻す）。
 */

if (!ReviewTabs::isValid($active ?? null)) {
    throw new InvalidArgumentException('口コミのタブの active には、expert か general を指定してください。');
}
/** @var string $active */
$tabCounts = isset($counts) && is_array($counts) ? $counts : [];

// タブのリンク先。今の URL の条件から tab と page を外し、選んだタブの tab を付ける。#reviews で口コミ領域へ移動する。
$request = $this->getRequest();
$baseQuery = $request->getQueryParams();
unset($baseQuery[ReviewTabs::QUERY_KEY], $baseQuery['page']);

$tabs = [];
foreach (ReviewTabs::LABELS as $type => $label) {
    $query = $baseQuery + [ReviewTabs::QUERY_KEY => $type];
    $count = $tabCounts[$type] ?? null;
    $tabs[$type] = [
        'label' => $label,
        'url' => $request->getPath() . '?' . http_build_query($query) . '#reviews',
        'count' => is_int($count) && $count >= 0 ? $count : null,
    ];
}

/*
 * HTML は、WAI-ARIA のタブの形（tablist・tab・tabpanel）にしている。読み上げソフトでは
 * 「専門家評価 タブ 選択中 1/2」のように読まれ、どのタブを開いているかが分かる（RLS-007「アクセシビリティ」）。
 * パネルは review_tab_panel.php が作る（id は ReviewTabs::panelId()）。
 *
 * E チームにお願いすること（動き。DTL-015「キーボード」、RLS-007 の E の担当）：
 *   ・最初に、選ばれていないタブ（aria-selected="false"）に tabindex="-1" を付ける。
 *     Tab キーでは選択中のタブにだけ止まり、タブの間は矢印キーで移動するようにするため。
 *     （JavaScript がないときは、どちらのタブにも Tab キーで移動できるよう、HTML には tabindex を付けていない）
 *   ・タブ（data-review-tab）が押されたら、ページを読み直さずに切り替える（リンクの移動を止める）：
 *     押したタブを aria-selected="true"・tabindex="0"、ほかのタブを aria-selected="false"・tabindex="-1" にする。
 *     対応するパネル（aria-controls の id。data-review-panel）の hidden を外し、ほかのパネルに hidden を付ける。
 *     URL は history.replaceState() で、押したタブのリンク先（href）にする（共有・再読み込みで同じタブを開くため。
 *     タブを切り替えるたびに「戻る」の履歴が増えないよう、push ではなく replace にする）
 *   ・タブにフォーカスがあるとき、左右の矢印キーで前後のタブへ移動して切り替える（端では反対の端へ回る）。
 *     Home キーで最初のタブ、End キーで最後のタブへ。どちらも移動と同時に切り替える
 *     （パネルの中身は最初から HTML にあり、切り替えに時間がかからないため）
 *
 * E チームにお願いすること（見た目。RLS-007 の E の担当）：
 *   ・review-tabs（タブの並び）、review-tabs__tab の選択中（[aria-selected="true"]）・未選択・フォーカスの見た目。
 *     選択中は色だけでなく、太さや下線などでも分かるようにする
 *   ・review-tabs__count（件数）の見た目
 *   ・スマートフォンでも押しやすい大きさ（SCR-014「4. レスポンシブ表示」）
 */
?>
<div class="review-tabs" role="tablist" aria-label="評価の種類" data-review-tabs>
    <?php foreach ($tabs as $type => $tab) : ?>
        <a
            class="review-tabs__tab"
            id="<?= h(ReviewTabs::tabId($type)) ?>"
            href="<?= $this->Url->build($tab['url']) ?>"
            role="tab"
            aria-selected="<?= $type === $active ? 'true' : 'false' ?>"
            aria-controls="<?= h(ReviewTabs::panelId($type)) ?>"
            data-review-tab="<?= h($type) ?>"
        >
            <span class="review-tabs__label"><?= h($tab['label']) ?></span>
            <?php if ($tab['count'] !== null) : ?>
                <span class="review-tabs__count">（<?= h($tab['count']) ?>件）</span>
            <?php endif; ?>
        </a>
    <?php endforeach; ?>
</div>
