<?php
/*
 * 【このファイルは？】
 * 一般口コミのカード 1 枚。投稿者の表示名とカテゴリ、総合評価（星）、本文、投稿日、更新の有無、公開してよい愛犬情報、
 * 本人の投稿の印と、編集・通報の操作を表示する。
 * 設計書 SCR-014 の RLS-010（一般口コミカード表示）と、SCR-004 の DTL-017「一般口コミ」にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\ReviewCategories;

/**
 * @var \App\View\AppView $this
 * @var \ArrayAccess<string, mixed>|array<string, mixed> $review 口コミ 1 件（Entity でも配列でもよい）。使う項目は下のとおり。
 *   項目名は仮（B・F チームと合意前）。決まったら、この表と、下の $field の呼び出しだけを書きかえる。
 *   - id：口コミの id（1 以上の整数。必須）
 *   - nickname：投稿者の表示名。空のときは「退会したユーザー」（RLS-010「退会者」。チーム横断 提案事項 10 節の将来の表示）
 *   - category：投稿時点の投稿者カテゴリの値（ReviewCategories の値。例：owner）。チーム横断 提案事項 7 節「区分は投稿時点」
 *   - rating：総合評価（1〜5 の整数）
 *   - body：本文
 *   - created：投稿日時（DateTimeInterface）
 *   - is_edited：投稿後に更新されたなら true。省略したときは、modified が created より後なら更新ありとする
 *   - dog：公開が許可された愛犬情報（現在の情報）。['breed' => 犬種の表示名, 'size' => 体格の表示名] か null。
 *     公開してよいのは犬種と体格だけ（チーム横断 提案事項 10 節）。名前・性格・画像は渡さない
 * @var bool|null $isOwn ログインしている人の投稿なら true（D チームが判定して渡す。RLS-010「本人表示」）
 * @var array|string|null $editUrl 本人の投稿の編集のリンク先（案：/review?id={施設ID}。SCR-013）
 * @var bool|null $canReport 「通報する」を出すなら true（D チームが判定して渡す。自分の投稿は false）
 * @var array<string, string>|null $categories カテゴリの名前（値 => 名前）。省略すると ReviewCategories::LABELS
 */

/*
 * 使い方（施設詳細の画面ファイル。SCR-004）：
 * 一般口コミのパネルの中で、口コミ 1 件ごとにこの部品を作り、review_card_list.php で並べる。
 *
 *    <?php
 *    $cards = [];
 *    foreach ($reviews as $review) {
 *        $cards[] = $this->element('review_card', [
 *            'review' => $review,
 *            'isOwn' => （D チームが渡す、本人の投稿かどうか）,
 *            'editUrl' => '/review?id=' . $facility->id,
 *            'canReport' => （D チームが渡す、通報できるかどうか）,
 *        ]);
 *    }
 *    ?>
 *    <?= $this->element('review_card_list', ['label' => '一般口コミ', 'cards' => $cards]) ?>
 *
 * 【決まり】
 * ・公開してよい口コミだけを渡す（非表示・削除済みは渡さない。RLS-002 は B・D の担当）。この部品では公開状態を見ない。
 * ・本人の投稿かどうか、通報できるかどうかは、この部品では判定しない（D チームの判定を 2 か所に作らないため）。
 * ・本文は h() で囲み、改行はそのまま改行として表示する（チーム横断 提案事項 7 節「改行は可」）。長くても省略しない。
 * ・本人の投稿には「あなたの口コミ」の印を付け、編集のリンクを出す。通報は出さない（RLS-010「操作」）。
 * ・「通報する」は、#351（RLS-014）でモーダルとつなぐまで、hidden で隠している（押しても開くモーダルがまだないため）。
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
    throw new InvalidArgumentException('一般口コミのカードの review には、id（1 以上の整数）を入れてください。');
}

// 投稿日は日本時間で表示する（アプリの標準のタイムゾーンは UTC のため。notice_modal.php と同じ）。
$displayTimezone = new DateTimeZone('Asia/Tokyo');
$formatDate = function (mixed $value) use ($displayTimezone): ?array {
    if (!$value instanceof DateTimeInterface) {
        return null;
    }
    $local = DateTimeImmutable::createFromInterface($value)->setTimezone($displayTimezone);

    // 表示はモック 12-detail-general.png の「2026.10.18」の形
    return ['text' => $local->format('Y.m.d'), 'datetime' => $local->format(DATE_ATOM)];
};

$nickname = $field('nickname');
$authorName = is_string($nickname) && trim($nickname) !== '' ? trim($nickname) : '退会したユーザー';

$categoryLabels = isset($categories) && is_array($categories) && $categories !== []
    ? $categories : ReviewCategories::LABELS;
$categoryValue = $field('category');
$categoryLabel = ReviewCategories::isValid($categoryValue, $categoryLabels) ? $categoryLabels[$categoryValue] : null;

$ratingValue = $field('rating');
$rating = is_int($ratingValue) && $ratingValue >= 1 && $ratingValue <= 5 ? $ratingValue : null;

$bodyValue = $field('body');
$body = is_string($bodyValue) ? trim($bodyValue) : '';

$created = $formatDate($field('created'));

$editedValue = $field('is_edited');
if (is_bool($editedValue)) {
    $isEdited = $editedValue;
} else {
    $createdValue = $field('created');
    $modifiedValue = $field('modified');
    $isEdited = $createdValue instanceof DateTimeInterface && $modifiedValue instanceof DateTimeInterface
        && $modifiedValue > $createdValue;
}

// 愛犬情報は、犬種と体格のうち、あるものだけを「・」でつなぐ（例：トイプードル・小型犬）。
$dogValue = $field('dog');
$dogParts = [];
if (is_array($dogValue) || $dogValue instanceof ArrayAccess) {
    foreach (['breed', 'size'] as $dogKey) {
        $dogPart = isset($dogValue[$dogKey]) && is_string($dogValue[$dogKey]) ? trim($dogValue[$dogKey]) : '';
        if ($dogPart !== '') {
            $dogParts[] = $dogPart;
        }
    }
}
$dogText = implode('・', $dogParts);

$isOwnReview = isset($isOwn) && $isOwn === true;
$editLink = $isOwnReview && isset($editUrl) && (is_string($editUrl) || is_array($editUrl)) && $editUrl !== ''
    ? $editUrl : null;
$showReport = !$isOwnReview && isset($canReport) && $canReport === true;

// 通報モーダルの id（review_report_modal.php と同じ report-（口コミの id））
$reportModalId = 'report-' . $reviewIdText;

/*
 * E チームにお願いすること（見た目。RLS-010 の E の担当「口コミカードと操作導線」。モック 12-detail-general.png）：
 *   ・review-card（カード）、review-card--own（本人の投稿。ほかのカードと見分けられるように）
 *   ・review-card__category（カテゴリのラベル）、__author（表示名）、__dog（愛犬情報）、__own（「あなたの口コミ」の印）
 *   ・review-card__rating の星。data-rating の数だけ塗った星にする。星の文字（★☆）は aria-hidden なので、
 *     アイコンに置きかえてもよい。読み上げは visually-hidden の「5 段階中 4」で伝える
 *   ・review-card__body（本文。長い文や URL のような続いた文字も、はみ出さずに折り返す。SCR-014「4」）
 *   ・review-card__date、__edited（「更新あり」）、__action（編集・通報）。スマートフォンで押しやすい大きさ
 */
?>
<article
    class="review-card review-card--general<?= $isOwnReview ? ' review-card--own' : '' ?>"
    id="review-<?= h($reviewIdText) ?>"
    data-review-id="<?= h($reviewIdText) ?>"
>
    <header class="review-card__header">
        <p class="review-card__meta">
            <?php if ($categoryLabel !== null) : ?>
                <span class="review-card__category"><?= h($categoryLabel) ?></span>
            <?php endif; ?>
            <span class="review-card__author"><?= h($authorName) ?></span>
            <?php if ($dogText !== '') : ?>
                <span class="review-card__dog">（<?= h($dogText) ?>）</span>
            <?php endif; ?>
            <?php if ($isOwnReview) : ?>
                <span class="review-card__own">あなたの口コミ</span>
            <?php endif; ?>
        </p>
        <?php if ($rating !== null) : ?>
            <p class="review-card__rating" data-rating="<?= h($rating) ?>">
                <span class="review-card__stars" aria-hidden="true"><?=
                    str_repeat('★', $rating) . str_repeat('☆', 5 - $rating)
                ?></span>
                <span class="visually-hidden">総合評価 5 段階中 <?= h($rating) ?></span>
            </p>
        <?php endif; ?>
    </header>

    <?php if ($body !== '') : ?>
        <p class="review-card__body"><?= nl2br(h($body)) ?></p>
    <?php endif; ?>

    <footer class="review-card__footer">
        <?php if ($created !== null) : ?>
            <time class="review-card__date" datetime="<?= h($created['datetime']) ?>"><?= h($created['text']) ?></time>
        <?php endif; ?>
        <?php if ($isEdited) : ?>
            <span class="review-card__edited">更新あり</span>
        <?php endif; ?>

        <?php if ($editLink !== null || $showReport) : ?>
            <div class="review-card__actions">
                <?php if ($editLink !== null) : ?>
                    <a class="review-card__action review-card__action--edit" href="<?= $this->Url->build($editLink) ?>">
                        編集する<span class="visually-hidden">：あなたの口コミ</span>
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
                        通報する<span class="visually-hidden">：<?= h($authorName) ?> さんの口コミ</span>
                    </button>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </footer>
</article>
