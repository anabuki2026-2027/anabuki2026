<?php
/*
 * 【このファイルは？】
 * 専門家評価のカード 1 枚。評価者の表示名と評価時点の認定、総合値、5 観点の点数、専門家コメント、評価日、
 * 本人の評価の印と、編集・通報の操作を表示する。
 * 設計書 SCR-014 の RLS-011（専門家評価カード表示）と、SCR-004 の DTL-017「専門家評価」にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\ExpertViewpoints;

/**
 * @var \App\View\AppView $this
 * @var \ArrayAccess<string, mixed>|array<string, mixed> $review 専門家評価 1 件（Entity でも配列でもよい）。使う項目は下のとおり。
 *   項目名は仮（B・F チームと合意前）。決まったら、この表と、下の $field の呼び出しだけを書きかえる。
 *   - id：専門家評価の id（1 以上の整数。必須）
 *   - nickname：評価者の表示名。空のときは「退会したユーザー」（RLS-011「退会者」。認定の表示は残す）
 *   - certification：評価時点の認定の表示（例：「認定2級」）。チーム横断 提案事項 7 節「評価時点の認定として表示」。
 *     公開してよい認定の情報だけを渡す（RLS-011「完成条件：非公開の資格情報を漏らさない」）。認定番号などは渡さない
 *   - scores：5 観点の点数（ExpertViewpoints の値 => 1〜5 の整数）
 *   - overall：総合値（5 観点から B チームが求めた値。RLS-003「専門家評価」）
 *   - body：専門家コメント
 *   - modified：評価日（最終更新日。チーム横断 提案事項 7 節「評価日は最終更新日」）。ないときは created
 * @var bool|null $isOwn ログインしている人の評価なら true（D チームが判定して渡す。RLS-011「本人表示」）
 * @var array|string|null $editUrl 本人の評価の編集のリンク先（案：/expert-review?id={施設ID}。SCR-015、X-18）
 * @var bool|null $canReport 「通報する」を出すなら true（D チームが判定して渡す。自分の評価は false）
 */

/*
 * 使い方（施設詳細の画面ファイル。SCR-004）：
 * 専門家評価のパネルの中で、1 件ごとにこの部品を作り、review_card_list.php で並べる（review_card.php と同じ）。
 *
 *    <?php
 *    $cards = [];
 *    foreach ($expertReviews as $expertReview) {
 *        $cards[] = $this->element('expert_review_card', [
 *            'review' => $expertReview,
 *            'isOwn' => （D チームが渡す、本人の評価かどうか）,
 *            'editUrl' => '/expert-review?id=' . $facility->id,
 *            'canReport' => （D チームが渡す、通報できるかどうか）,
 *        ]);
 *    }
 *    ?>
 *    <?= $this->element('review_card_list', ['label' => '専門家評価', 'cards' => $cards]) ?>
 *
 * 【決まり】
 * ・公開してよい評価だけを渡す。この部品では公開状態や資格の状態を見ない（RLS-002 は B・D の担当）。
 * ・一般口コミと見分けられるよう、class に review-card--expert を付け、「専門家」の印と認定を出す（RLS-011「完成条件」）。
 * ・5 観点は ExpertViewpoints の順番で出す。点数がない観点は「未評価」と出し、0 と出さない。
 * ・総合値と点数は、渡された値を表示するだけ。計算はしない（B チームの担当）。
 * ・専門家どうしの評価（モック 39 の「有識者どうしの評価」）は、初回公開に含めないので出さない（RLS-012・013）。
 * ・「通報する」は、#351（RLS-014）でモーダルとつなぐまで、hidden で隠している（review_card.php と同じ）。
 */

$field = function (string $key) use ($review): mixed {
    if ((is_array($review) || $review instanceof ArrayAccess) && isset($review[$key])) {
        return $review[$key];
    }

    return null;
};

$reviewId = $field('id');
$reviewIdText = is_int($reviewId) || is_string($reviewId) ? (string)$reviewId : '';
if (!preg_match('/\A[1-9][0-9]*\z/', $reviewIdText)) {
    throw new InvalidArgumentException('専門家評価のカードの review には、id（1 以上の整数）を入れてください。');
}

// 評価日は日本時間で表示する（アプリの標準のタイムゾーンは UTC のため。notice_modal.php と同じ）。
$displayTimezone = new DateTimeZone('Asia/Tokyo');
$formatDate = function (mixed $value) use ($displayTimezone): ?array {
    if (!$value instanceof DateTimeInterface) {
        return null;
    }
    $local = DateTimeImmutable::createFromInterface($value)->setTimezone($displayTimezone);

    // 表示はモック 04-detail.png の「2026.10.19」の形
    return ['text' => $local->format('Y.m.d'), 'datetime' => $local->format(DATE_ATOM)];
};

$nickname = $field('nickname');
$authorName = is_string($nickname) && trim($nickname) !== '' ? trim($nickname) : '退会したユーザー';

$certificationValue = $field('certification');
$certification = is_string($certificationValue) ? trim($certificationValue) : '';

$overall = ExpertViewpoints::format($field('overall'));

// 5 観点。ExpertViewpoints の順番で、点数を表示の形にする（ないものは null →「未評価」）。
$scoresValue = $field('scores');
$scores = [];
foreach (ExpertViewpoints::LABELS as $viewpoint => $viewpointLabel) {
    $score = (is_array($scoresValue) || $scoresValue instanceof ArrayAccess) && isset($scoresValue[$viewpoint])
        ? $scoresValue[$viewpoint] : null;
    $scores[] = ['label' => $viewpointLabel, 'score' => ExpertViewpoints::format($score)];
}

$bodyValue = $field('body');
$body = is_string($bodyValue) ? trim($bodyValue) : '';

$reviewDate = $formatDate($field('modified')) ?? $formatDate($field('created'));

$isOwnReview = isset($isOwn) && $isOwn === true;
$editLink = $isOwnReview && isset($editUrl) && (is_string($editUrl) || is_array($editUrl)) && $editUrl !== ''
    ? $editUrl : null;
$showReport = !$isOwnReview && isset($canReport) && $canReport === true;

// カードと通報モーダルの id。一般口コミと専門家評価は別の表になる見込みで、同じ番号の id がありうるので、
// 一般口コミ（review-（id）・report-（id））と重ならないよう expert を入れる。
// 通報モーダル（review_report_modal.php）を report-expert-（id）で作れるようにするのは #351。
$cardId = 'expert-review-' . $reviewIdText;
$reportModalId = 'report-expert-' . $reviewIdText;

/*
 * E チームにお願いすること（見た目。RLS-011 の E の担当「一般口コミと識別できる専門家評価カード」。
 * モック 04-detail.png・39-detail-expert-peer.png）：
 *   ・review-card--expert（一般口コミのカードと見分けられる色や枠）、review-card--own（本人の評価）
 *   ・review-card__badge（「専門家」の印）、__certification（認定のラベル）、__own（「あなたの評価」の印）
 *   ・review-card__overall（総合値。カードの右上に大きく）
 *   ・review-card__scores（5 観点。モックでは 1 行に横並び。狭い画面では折り返す。はみ出さない。SCR-014「4」）
 *   ・review-card__score--empty（未評価の観点）
 *   ・本文、日付、操作は review_card.php と同じ class 名
 */
?>
<article
    class="review-card review-card--expert<?= $isOwnReview ? ' review-card--own' : '' ?>"
    id="<?= h($cardId) ?>"
    data-review-id="<?= h($reviewIdText) ?>"
    data-review-type="expert"
>
    <header class="review-card__header">
        <p class="review-card__meta">
            <span class="review-card__badge">専門家</span>
            <?php if ($certification !== '') : ?>
                <span class="review-card__certification">評価時点の認定：<?= h($certification) ?></span>
            <?php endif; ?>
            <span class="review-card__author"><?= h($authorName) ?></span>
            <?php if ($isOwnReview) : ?>
                <span class="review-card__own">あなたの評価</span>
            <?php endif; ?>
        </p>
        <?php if ($overall !== null) : ?>
            <p class="review-card__overall">
                <span class="review-card__overall-label">総合</span>
                <span class="review-card__overall-value"><?= h($overall) ?></span>
                <span class="visually-hidden">（5 点満点）</span>
            </p>
        <?php endif; ?>
    </header>

    <dl class="review-card__scores">
        <?php foreach ($scores as $item) : ?>
            <div class="review-card__score<?= $item['score'] === null ? ' review-card__score--empty' : '' ?>">
                <dt class="review-card__score-label"><?= h($item['label']) ?></dt>
                <dd class="review-card__score-value"><?= h($item['score'] ?? '未評価') ?></dd>
            </div>
        <?php endforeach; ?>
    </dl>

    <?php if ($body !== '') : ?>
        <p class="review-card__body"><?= nl2br(h($body)) ?></p>
    <?php endif; ?>

    <footer class="review-card__footer">
        <?php if ($reviewDate !== null) : ?>
            <time class="review-card__date" datetime="<?= h($reviewDate['datetime']) ?>"><?= h($reviewDate['text']) ?></time>
        <?php endif; ?>

        <?php if ($editLink !== null || $showReport) : ?>
            <div class="review-card__actions">
                <?php if ($editLink !== null) : ?>
                    <a class="review-card__action review-card__action--edit" href="<?= $this->Url->build($editLink) ?>">
                        編集する<span class="visually-hidden">：あなたの専門家評価</span>
                    </a>
                <?php endif; ?>
                <?php if ($showReport) : ?>
                    <?php // #351 でモーダルとつなぐまで隠しておく（開くモーダルがまだないため） ?>
                    <button
                        type="button"
                        class="review-card__action review-card__action--report"
                        aria-haspopup="dialog"
                        aria-controls="<?= h($reportModalId) ?>"
                        data-modal-open="<?= h($reportModalId) ?>"
                        hidden
                    >
                        通報する<span class="visually-hidden">：<?= h($authorName) ?> さんの専門家評価</span>
                    </button>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </footer>
</article>
