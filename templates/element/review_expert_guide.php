<?php
/*
 * 【このファイルは？】
 * 専門家が口コミ投稿の画面を開いたときに、この画面は一般口コミ用で、5 つの観点の専門家評価は専用の画面から
 * 投稿することを案内し、専門家評価の画面へのリンクを出す。設計書 SCR-013 の REV-007（専門家評価画面への案内）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var int|string $facilityId 施設の id（1 以上の整数。必須）。専門家評価の画面の URL に付ける
 * @var bool|null $isExpert 資格が承認済みの専門家なら true（D チームが判定して渡す）。true でないときは何も出さない
 * @var bool|null $hasExpertReview その施設に、本人の専門家評価がもうあるなら true（1 人 1 施設 1 件。リンクの文字が「編集」になる）
 */

/*
 * 使い方（口コミ投稿・編集の画面ファイル。SCR-013。口コミのフォームの近く（REV-007「配置場所」）。
 * 投稿対象施設・投稿者の表示（review_target.php）のすぐ下、フォームの前に置く）：
 *
 *    <?= $this->element('review_expert_guide', [
 *        'facilityId' => $facility->id,
 *        'isExpert' => $isExpert,               // D チームが渡す
 *        'hasExpertReview' => $hasExpertReview, // D チームが渡す
 *    ]) ?>
 *
 * 【決まり】
 * ・表示するのは、資格が承認済みの専門家のときだけ（REV-007「表示条件」）。isExpert が true でないときは何も出さない。
 *   資格の確認待ちの人を、専門家評価の画面へまちがえて案内しないようにするため（REV-008「完成条件」）。
 *   専門家かどうかの判定は D チーム。この部品は判定しない。リンクを押しても、専門家評価の画面で D チームがもう一度確かめる。
 * ・資格がまだ承認されていない人への案内（REV-008）は、この部品では出さない（D チームが主担当。C の Issue はまだない）。
 * ・専門家も、このまま一般口コミを投稿できる（REV-007「投稿継続」）。そのことも文で伝える。
 * ・専門家評価の画面の URL は /expert-review?id={施設ID}（仮。review_post_link.php と同じ。チーム横断 提案事項、X-18）。
 * ・本人の専門家評価がもうあるときは、リンクを「自分の専門家評価を編集する」にする（review_post_link.php と同じ言葉）。
 * ・画面の表記は「専門家」にする（チーム横断 提案事項「名称」。設計書の「有識者」は使わない）。
 */

$facilityIdText = isset($facilityId) && (is_int($facilityId) || is_string($facilityId)) ? (string)$facilityId : '';
if (!preg_match('/\A[1-9][0-9]*\z/', $facilityIdText)) {
    throw new InvalidArgumentException('専門家評価画面への案内の facilityId には、施設の id（1 以上の整数）を指定してください。');
}
if (!isset($isExpert) || $isExpert !== true) {
    return;
}
$hasOwnExpertReview = isset($hasExpertReview) && $hasExpertReview === true;

$expertReviewUrl = '/expert-review?' . http_build_query(['id' => $facilityIdText]);
$linkLabel = $hasOwnExpertReview ? '自分の専門家評価を編集する' : '専門家評価を投稿する';

/*
 * E チームにお願いすること（見た目。モックにはないので、施設のカード（review-target）の下に置く、目立ちすぎない案内の枠）：
 *   ・review-expert-guide（枠）、__title（「専門家の方へ」）、__text（説明の文）
 *   ・review-expert-guide__link（専門家評価の画面へのリンク。施設詳細の review-post__link--expert と見た目をそろえる。
 *     フォームの「投稿する」ボタンより目立たないようにする。一般口コミの投稿を続けることもできるため）
 *   ・入力の途中でこのリンクを押すと、書いた内容が消える。入力途中で離れるときの確認（REV-011 のキャンセルと同じ動き）を
 *     このリンクにも付けるかを相談する。付けるときの目印は data-review-expert-guide-link
 */
?>
<aside class="review-expert-guide" aria-label="専門家評価の案内" data-review-expert-guide>
    <p class="review-expert-guide__title">専門家の方へ</p>
    <p class="review-expert-guide__text">
        この画面は、総合評価とコメントで投稿する一般口コミ用です。5 つの観点で評価する専門家評価は、専用の画面から投稿してください。
    </p>
    <p class="review-expert-guide__text">このまま一般口コミを投稿することもできます。</p>
    <p>
        <a
            class="review-expert-guide__link"
            href="<?= $this->Url->build($expertReviewUrl) ?>"
            data-review-expert-guide-link
        ><?= h($linkLabel) ?></a>
    </p>
</aside>
