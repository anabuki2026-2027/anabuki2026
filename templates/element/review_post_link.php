<?php
/*
 * 【このファイルは？】
 * 口コミ・専門家評価の投稿の案内。ログインしているか、専門家か、もう投稿しているか、投稿できない施設かによって、
 * 投稿・編集の画面へのリンクや、ログイン画面への案内、投稿できない理由を出し分ける。
 * 設計書 SCR-014 の RLS-016（口コミ投稿導線）と、SCR-004 の DTL-017「0 件時」の投稿導線にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var int|string $facilityId 施設の id（1 以上の整数。必須）。投稿の画面の URL に付ける
 * @var bool|null $isExpert 資格が承認済みの専門家なら true（D チームが判定して渡す。RLS-016「有識者」）
 * @var bool|null $hasReview その施設に、本人の一般口コミがもうあるなら true（1 会員 1 施設 1 件。2 回目からは編集）
 * @var bool|null $hasExpertReview その施設に、本人の専門家評価がもうあるなら true（1 人 1 施設 1 件）
 * @var string|null $closedReason 投稿できない理由（例：「休業中のため、新しい口コミは受け付けていません。」）。
 *   null や空なら投稿できる。D チームが施設の状態から決めて渡す（RLS-016「投稿不可施設」）
 * @var string|null $variant 表示の形。banner（一覧の下の帯。省略したとき）か compact（ボタンだけ）
 */

/*
 * 使い方（施設詳細の画面ファイル。SCR-004）：
 * 1. 一覧の下（RLS-016「一般口コミ一覧の下部」）：review_section.php の post に、banner で渡す。
 * 2. 0 件の表示（RLS-009）：review_empty.php の post に、compact で渡す。
 * 3. 評価概要の近く（RLS-016「評価概要付近」）：評価概要（RLS-003〜006）を作るときに、compact をその中に置く。
 *
 *    <?= $this->element('review_section', [
 *        ...
 *        'post' => $this->element('review_post_link', [
 *            'facilityId' => $facility->id,
 *            'isExpert' => $isExpert,               // D チームが渡す
 *            'hasReview' => $hasReview,             // D チームが渡す
 *            'hasExpertReview' => $hasExpertReview, // D チームが渡す
 *            'closedReason' => $postClosedReason,   // D チームが渡す（投稿できるときは null）
 *        ]),
 *    ]) ?>
 *
 * 【表示の出し分け】（URL は チーム横断 提案事項の案。D チームと合意前）
 * | 状態                   | 表示                                                                          |
 * | 投稿できない施設       | banner：理由の文だけ。compact：何も出さない（0 件の表示に「投稿してみませんか」を出さないため） |
 * | 未ログイン             | 「ログインして口コミを投稿する」→ /login?redirect=/review?id={施設ID}（ログイン後に投稿画面へ戻る） |
 * | ログイン中             | 「口コミを投稿する」→ /review?id={施設ID}。投稿済みなら「自分の口コミを編集する」 |
 * | ログイン中（専門家）   | 上に加えて「専門家評価を投稿する」→ /expert-review?id={施設ID}（X-18）。投稿済みなら編集。2 つの違いを 1 行で添える |
 *
 * ・ログインしているかどうかは、header.php と同じく、ログインの仕組みが入れる identity だけで判断する（COM-005）。
 * ・専門家かどうか、投稿済みか、投稿できない施設かは、この部品では判定しない（D チームの担当。RLS-016 の D の担当）。
 *   リンクを出しても、投稿の画面を開いたときに D チームがもう一度確かめる。
 * ・未ログインのときは、専門家かどうかが分からないので、一般口コミの案内だけを出す。
 *   専門家は、ログインして戻ってきたときに、専門家評価の案内が出る。
 * ・モック 39 の「評価を投稿すると 10pt（仮）がたまります」は出さない（ポイントの制度が決まっていないため。EXP-010）。
 */

$facilityIdText = isset($facilityId) && (is_int($facilityId) || is_string($facilityId)) ? (string)$facilityId : '';
if (!preg_match('/\A[1-9][0-9]*\z/', $facilityIdText)) {
    throw new InvalidArgumentException('投稿の案内の facilityId には、施設の id（1 以上の整数）を指定してください。');
}
$variantValue = $variant ?? 'banner';
if ($variantValue !== 'banner' && $variantValue !== 'compact') {
    throw new InvalidArgumentException('投稿の案内の variant には、banner か compact を指定してください。');
}
$isExpertUser = isset($isExpert) && $isExpert === true;
$hasOwnReview = isset($hasReview) && $hasReview === true;
$hasOwnExpertReview = isset($hasExpertReview) && $hasExpertReview === true;
$closedText = isset($closedReason) && is_string($closedReason) ? trim($closedReason) : '';

// ログイン状態は、サーバーで確認したもの（ログインの仕組みが入れる identity）だけを使う（header.php と同じ。COM-005）。
$isLoggedIn = $this->getRequest()->getAttribute('identity') !== null;

// 投稿の画面の URL（仮。SCR-013 は /review?id=、SCR-015 は /expert-review?id=。チーム横断 提案事項、X-18）。
// ログイン画面の URL と戻り先の名前（redirect）は、header.php・review_report_action.php と同じ（仮。X-17）。
$reviewUrl = '/review?' . http_build_query(['id' => $facilityIdText]);
$expertReviewUrl = '/expert-review?' . http_build_query(['id' => $facilityIdText]);
$loginUrl = '/login?' . http_build_query(['redirect' => $reviewUrl]);

// 出すリンク（label：ボタンの文字、url：リンク先、description：違いの説明、kind：見た目の目印）
$links = [];
if ($closedText === '') {
    if (!$isLoggedIn) {
        $links[] = ['label' => 'ログインして口コミを投稿する', 'url' => $loginUrl, 'description' => null, 'kind' => 'login'];
    } else {
        $links[] = [
            'label' => $hasOwnReview ? '自分の口コミを編集する' : '口コミを投稿する',
            'url' => $reviewUrl,
            'description' => $isExpertUser ? '利用者のひとりとして、総合評価とコメントを投稿します。' : null,
            'kind' => 'general',
        ];
        if ($isExpertUser) {
            $links[] = [
                'label' => $hasOwnExpertReview ? '自分の専門家評価を編集する' : '専門家評価を投稿する',
                'url' => $expertReviewUrl,
                'description' => '専門家として、5 つの観点で評価します。',
                'kind' => 'expert',
            ];
        }
    }
}

// compact で投稿できない施設のときは、何も出さない（呼び出す側の 0 件の表示が「投稿してみませんか」を出さないように、空にする）。
if ($variantValue === 'compact' && $links === []) {
    return;
}

/*
 * E チームにお願いすること（見た目。モック 04-detail.png・12-detail-general.png の「この店舗に行ったことがありますか？」の帯）：
 *   ・review-post--banner（帯。文とボタンを横に並べ、狭い画面では縦に並べる）、review-post--compact（ボタンだけ）
 *   ・review-post__title、__lead（説明の文）、__closed（投稿できない理由）
 *   ・review-post__link（ボタン。モックの「ログインして評価する →」の形）。
 *     review-post__link--expert（専門家評価）は、一般口コミのボタンと見分けられるようにする
 *   ・review-post__description（専門家に出す、2 つのボタンの違いの説明）
 */
?>
<div class="review-post review-post--<?= h($variantValue) ?>" data-review-post>
    <?php if ($variantValue === 'banner') : ?>
        <p class="review-post__title">この施設に行ったことがありますか？</p>
        <?php if ($closedText !== '') : ?>
            <p class="review-post__closed"><?= h($closedText) ?></p>
        <?php elseif (!$isLoggedIn) : ?>
            <p class="review-post__lead">口コミの投稿にはログインが必要です。アカウントがない方は、ログイン画面から新規登録へ進めます。</p>
        <?php endif; ?>
    <?php endif; ?>

    <?php if ($links !== []) : ?>
        <ul class="review-post__list">
            <?php foreach ($links as $link) : ?>
                <li class="review-post__item">
                    <a class="review-post__link review-post__link--<?= h($link['kind']) ?>" href="<?= $this->Url->build($link['url']) ?>">
                        <?= h($link['label']) ?>
                    </a>
                    <?php if ($link['description'] !== null && $variantValue === 'banner') : ?>
                        <p class="review-post__description"><?= h($link['description']) ?></p>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
