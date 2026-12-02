<?php
/*
 * 【このファイルは？】
 * 施設詳細の口コミ領域（口コミ・評価のセクション）の中身の並び。評価概要、種別の切り替え、一覧、投稿の案内を置く場所を、
 * 決まった順番で並べ、口コミ・評価の領域の外わく（facility_reviews.php）の中に入れる。
 * 設計書 SCR-014 の RLS-001（口コミセクション表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|null $summary 評価概要の HTML（RLS-003〜006。平均・件数・割合・5 観点・投稿者カテゴリ）
 * @var string|null $tabs 種別の切り替えの HTML（RLS-007。「専門家評価」「一般口コミ」のタブ）
 * @var string|null $list 一覧の HTML（RLS-008〜011。絞り込み、カード、0 件の表示）
 * @var string|null $post 一覧の下に置く投稿の案内の HTML（RLS-016「一般口コミ一覧の下部」）
 * @var int|null $headingLevel 見出し「みんなの評価」の段（2〜6）。省略すると 2。facility_reviews.php にそのまま渡す
 */

/*
 * 使い方（施設詳細の画面ファイル。SCR-004）：
 * 施設情報・設備情報より下（RLS-001「配置場所」）で、次のように読み込む。
 * それぞれの中身は、担当の Issue で作る部品（element）で作り、HTML にして渡す。まだない場所は省略してよい
 * （省略した場所は、外枠ごと出さない）。
 *
 *    <?= $this->element('review_section', [
 *        'summary' => $this->element('review_summary', [...]),   // RLS-003〜006（部品の名前は仮）
 *        'tabs' => $this->element('review_tabs', [...]),         // RLS-007（review_tabs.php の「使い方 2」）
 *        'list' => $this->element('review_tab_panel', [...]) . … // RLS-007〜011（タブの数だけ並べる）
 *        'post' => $this->element('review_post_link', [...]),    // RLS-016
 *    ]) ?>
 *
 * 【決まり】
 * ・中身はそのまま表示するので、利用者の入力した文字（口コミの本文、ニックネームなど）は、
 *   中身を作る部品の側で h() で囲んでおく。
 * ・施設が存在しない・非公開のときは、この部品を読み込まない。D チームの Controller が施設詳細の画面ごと
 *   エラー画面（404 など）にするので、口コミも表示されない（RLS-001「エラー時」）。
 * ・直接表示（RLS-001「直接表示」、SCR-004 の DTL-020）：外わく（facility_reviews.php）の見出しの id が reviews。
 *   施設詳細の中のリンクや、ほかの画面からのリンクの最後に #reviews を付けると、口コミ領域が表示される。
 *   例：<a href="#reviews">口コミを見る</a>、施設詳細の URL + '#reviews'
 *   1 つのページに、この部品（と facility_reviews.php）は 1 回だけ置く（id が重ならないように）。
 *   この部品を使うときは、facility_reviews.php を別に置かない（この部品の中で使っているため）。
 * ・タブの順番と名前、最初に開くタブは、C チーム決定事項 9 のとおり（タブの部品の側で扱う）。
 * ・施設詳細に出す件数は、各タブ 3 件（C チーム決定事項 8）。一覧の部品の側で扱う。
 */

// 中身を受け取る。文字以外や、空白だけのときは「なし」として扱う。
$slotHtml = fn(mixed $value): string => is_string($value) && trim($value) !== '' ? $value : '';
$summaryHtml = $slotHtml($summary ?? null);
$tabsHtml = $slotHtml($tabs ?? null);
$listHtml = $slotHtml($list ?? null);
$postHtml = $slotHtml($post ?? null);

/*
 * E チームにお願いすること（見た目。RLS-001 の E の担当「施設情報との区切りと口コミ領域のレイアウト」）：
 *   ・施設情報・設備情報との区切りと、#reviews で移動したときの見出しの位置は、外わく（facility_reviews.php）のとおり
 *   ・中の 4 つの場所（review-section__summary・__tabs・__list・__post）の並びと余白。
 *     並び順は HTML の順番（評価概要 → 種別の切り替え → 一覧 → 投稿の案内）のままにする。
 *     読み上げソフトとキーボードの移動の順番が、この順番になるため
 *   ・レスポンシブ（SCR-014「4. レスポンシブ表示」）：
 *     スマートフォンは評価概要とカードを 1 列、PC は読みやすい幅。どの幅でも横スクロールを出さない
 *
 * モック（04-detail.png）では、評価概要（DTL-013「評価のまとめ」）が施設情報の横の列に、
 * このセクションとは離れて置かれている。設計書 RLS-001・RLS-003 は「口コミ領域上部」なので、設計書に合わせて
 * このセクションの中に置いている。
 */
?>
<?php $this->start('reviewSectionContent'); ?>
<div class="review-section" data-review-section>
    <?php if ($summaryHtml !== '') : ?>
        <?php // 評価概要（RLS-003〜006）。口コミ領域の上部 ?>
        <div class="review-section__summary">
            <?= $summaryHtml ?>
        </div>
    <?php endif; ?>

    <?php if ($tabsHtml !== '') : ?>
        <?php // 種別の切り替え（RLS-007）。評価概要と一覧の間 ?>
        <div class="review-section__tabs">
            <?= $tabsHtml ?>
        </div>
    <?php endif; ?>

    <?php if ($listHtml !== '') : ?>
        <?php // 口コミ・専門家評価の一覧（RLS-008〜011）。0 件の表示（RLS-009）も、この中に出す ?>
        <div class="review-section__list">
            <?= $listHtml ?>
        </div>
    <?php endif; ?>

    <?php if ($postHtml !== '') : ?>
        <?php // 投稿の案内（RLS-016）。一覧の下部 ?>
        <div class="review-section__post">
            <?= $postHtml ?>
        </div>
    <?php endif; ?>
</div>
<?php $this->end(); ?>
<?php
// ビューブロックは取り出したら空にしておく（review_report_modal.php と同じ）。
$sectionContent = $this->fetch('reviewSectionContent');
$this->reset('reviewSectionContent');

// 外わく（見出し「みんなの評価」と #reviews の目印。DTL-020）は facility_reviews.php を使う。
// 同じ領域の外わくを 2 つ作らないため（見出しや id="reviews" が重ならないように）。
$facilityReviewsOptions = ['content' => $sectionContent];
if (isset($headingLevel) && is_int($headingLevel)) {
    $facilityReviewsOptions['headingLevel'] = $headingLevel;
}
?>
<?= $this->element('facility_reviews', $facilityReviewsOptions) ?>
