<?php
/*
 * 【このファイルは？】
 * 施設詳細の口コミ領域（口コミ・評価のセクション）の外枠。評価概要、種別の切り替え、一覧、投稿の案内を置く場所を、
 * 決まった順番で並べる。設計書 SCR-014 の RLS-001（口コミセクション表示）にあたる。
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
 * @var string|null $title セクションの見出し。省略すると「みんなの評価」（モック 04-detail.png の文字）
 */

/*
 * 使い方（施設詳細の画面ファイル。SCR-004）：
 * 施設情報・設備情報より下（RLS-001「配置場所」）で、次のように読み込む。
 * それぞれの中身は、担当の Issue で作る部品（element）で作り、HTML にして渡す。まだない場所は省略してよい
 * （省略した場所は、外枠ごと出さない）。
 *
 *    <?= $this->element('review_section', [
 *        'summary' => $this->element('review_summary', [...]),   // RLS-003〜006（部品の名前は仮）
 *        'tabs' => $this->element('review_tabs', [...]),         // RLS-007（使い方は review_tabs.php）
 *        'list' => $this->element('review_tab_panel', [...]) . … // RLS-007〜011（タブの数だけ並べる）
 *        'post' => $this->element('review_post_link', [...]),    // RLS-016・#353（部品の名前は仮）
 *    ]) ?>
 *
 * 【決まり】
 * ・中身はそのまま表示するので、利用者の入力した文字（口コミの本文、ニックネームなど）は、
 *   中身を作る部品の側で h() で囲んでおく。
 * ・施設が存在しない・非公開のときは、この部品を読み込まない。D チームの Controller が施設詳細の画面ごと
 *   エラー画面（404 など）にするので、口コミも表示されない（RLS-001「エラー時」）。
 * ・直接表示（RLS-001「直接表示」、SCR-004 の DTL-020）：このセクションの id は reviews で固定。
 *   施設詳細の中のリンクや、ほかの画面からのリンクの最後に #reviews を付けると、口コミ領域が表示される。
 *   例：<a href="#reviews">口コミを見る</a>、施設詳細の URL + '#reviews'
 *   1 つのページに、この部品は 1 回だけ置く（id が重ならないように）。
 * ・タブの順番と名前、最初に開くタブは、C チーム決定事項 9 のとおり（タブの部品の側で扱う）。
 * ・施設詳細に出す件数は、各タブ 3 件（C チーム決定事項 8）。一覧の部品の側で扱う。
 */

// 中身を受け取る。文字以外や、空白だけのときは「なし」として扱う。
$slotHtml = fn(mixed $value): string => is_string($value) && trim($value) !== '' ? $value : '';
$summaryHtml = $slotHtml($summary ?? null);
$tabsHtml = $slotHtml($tabs ?? null);
$listHtml = $slotHtml($list ?? null);
$postHtml = $slotHtml($post ?? null);
$titleText = isset($title) && is_string($title) && trim($title) !== '' ? trim($title) : 'みんなの評価';

/*
 * E チームにお願いすること（見た目。RLS-001 の E の担当「施設情報との区切りと口コミ領域のレイアウト」）：
 *   ・review-section（セクション全体）と、施設情報・設備情報との区切り
 *   ・中の 4 つの場所（review-section__summary・__tabs・__list・__post）の並びと余白。
 *     並び順は HTML の順番（評価概要 → 種別の切り替え → 一覧 → 投稿の案内）のままにする。
 *     読み上げソフトとキーボードの移動の順番が、この順番になるため
 *   ・#reviews で移動したとき、固定のヘッダーに見出しが隠れないようにする（scroll-margin-top など）
 *   ・レスポンシブ（SCR-014「4. レスポンシブ表示」）：
 *     スマートフォンは評価概要とカードを 1 列、PC は読みやすい幅。どの幅でも横スクロールを出さない
 *
 * モック（04-detail.png）では、評価概要（DTL-013「評価のまとめ」）が施設情報の横の列に、
 * このセクションとは離れて置かれている。設計書 RLS-001・RLS-003 は「口コミ領域上部」なので、設計書に合わせて
 * このセクションの中に置いている。
 */
?>
<section class="review-section" id="reviews" aria-labelledby="reviews-title" data-review-section>
    <h2 class="review-section__title" id="reviews-title"><?= h($titleText) ?></h2>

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
</section>
