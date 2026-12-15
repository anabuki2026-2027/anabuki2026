<?php
/*
 * 【このファイルは？】
 * 口コミの投稿・編集で、送ったあとに入力エラーで戻ってきたときに出す、エラーの概要（どの項目に、どんな誤りがあるかの一覧）。
 * 画面を開いたとき、フォーカスをこの概要へ移す。設計書 SCR-013 の REV-011（フォームエラー表示・キャンセル）のエラー表示にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\NoticeMessages;

/**
 * @var \App\View\AppView $this
 * @var array<string, mixed>|null $errors 項目ごとのエラー（項目名 => 文字、または文字の配列）。
 *   省略すると、Form->create() に渡した Entity のエラー（B チームの入力チェックの結果）を使う
 * @var bool|null $autofocus 画面を開いたときに、この概要へフォーカスを移すなら true（省略したとき）
 */

/*
 * 使い方（口コミ投稿・編集の画面ファイル。SCR-013。口コミのフォームの中の、いちばん上（総合評価の前）に置く）：
 *
 *    <?= $this->Form->create($review, ['id' => 'review-form', 'data-leave-guard' => true]) ?>
 *        <?= $this->element('review_error_summary') ?>
 *        <?= $this->element('review_rating_input') ?>
 *        <?= $this->element('review_comment_input') ?>
 *        （キャンセル（review_cancel.php）と「投稿する」のボタン）
 *    <?= $this->Form->end() ?>
 *
 * ・Form->create() に Entity を渡せば、B チームの入力チェックのエラーが自動で一覧に入る。
 *   errors を渡すのは、確認用のページなど、Entity がないときだけでよい。
 * ・エラーがないときは、何も出さない。
 *
 * 【エラーの出し方（REV-011「エラー表示」）】
 * ・項目ごとのエラーは、それぞれの入力欄の部品が、入力欄の近くに出す（review_rating_input.php・review_comment_input.php）。
 * ・この部品は、フォーム全体の概要として、エラーのある項目を「項目名：エラーの文」の一覧で、フォームに並ぶ順に出す。
 *   一覧の項目は、その入力欄へのリンク（href="#入力欄の id"）にする。押すと入力欄へ移り、すぐ直せる。
 * ・項目と入力欄の id は、下の $fields に書く（入力欄の部品と合わせる）。
 *   総合評価は、ラジオボタンの 1 つ目（rating-1。FormHelper が付ける id）へ移る。
 * ・$fields にない項目のエラー（施設や投稿者のエラーなど）が来たときも、隠さずに、リンクなしで一覧の最後に出す。
 *
 * 【フォーカス（REV-011「最初のエラーを確認しやすくする」）】
 * ・概要に autofocus と tabindex="-1" を付ける。送ったあとに戻ってきた画面を開くと、フォーカスが概要へ移り、
 *   読み上げソフトが見出し（「入力内容を確認してください（2 か所）」など）を最初に読み上げる（register_error_summary.php と同じ）。
 *   見出しの下の一覧の 1 つ目が、最初のエラーへのリンクになる。JavaScript は使わない。
 *
 * 【入力の保持（REV-011「入力保持」）】
 * ・エラーで戻ったとき、選んだ評価とコメントは、Form->create() の Entity から、それぞれの入力欄に戻る
 *   （review_rating_input.php・review_comment_input.php）。D チームは、エラーのときに Entity を画面へ渡し直す。
 * ・保存の処理そのものに失敗したとき（入力の誤りではないとき）の表示は、REV-012（口コミ投稿処理）で扱う。この部品では出さない。
 */

// フォームの項目（項目名 => 画面の項目名と、一覧のリンクで移る入力欄の id）。フォームに並ぶ順に書く。
// 項目名（rating・body）は仮。入力欄の部品の $fieldName と同じにする。
$fields = [
    'rating' => ['label' => '総合評価', 'id' => 'rating-1'],
    'body' => ['label' => 'コメント', 'id' => 'review-comment'],
];

// エラーの文字を、文字の配列にそろえる（Entity の getErrors() は ['_required' => '文', ...] の形）。
$normalizeErrors = function (mixed $messages): array {
    if (is_string($messages)) {
        $messages = [$messages];
    }
    if (!is_array($messages)) {
        return [];
    }

    return array_values(array_filter(
        $messages,
        fn(mixed $message): bool => is_string($message) && trim($message) !== '',
    ));
};

// 一覧に出すエラー（フォームに並ぶ順）。
$errorSource = isset($errors) && is_array($errors) ? $errors : null;
$errorItems = [];
foreach ($fields as $fieldName => $field) {
    $messages = $errorSource !== null
        ? $normalizeErrors($errorSource[$fieldName] ?? null)
        : $normalizeErrors($this->Form->context()->error($fieldName));
    if ($messages !== []) {
        $errorItems[] = ['label' => $field['label'], 'id' => $field['id'], 'messages' => $messages];
    }
}
// $fields にない項目のエラー（errors を渡されたときだけ）。隠さずに、リンクなしで出す。
if ($errorSource !== null) {
    foreach ($errorSource as $fieldName => $messages) {
        if (!isset($fields[$fieldName])) {
            $messages = $normalizeErrors($messages);
            if ($messages !== []) {
                $errorItems[] = ['label' => '', 'id' => '', 'messages' => $messages];
            }
        }
    }
}

// エラーがなければ、何も出さない。
if ($errorItems === []) {
    return;
}

$useAutofocus = !isset($autofocus) || $autofocus !== false;
$titleId = 'review-errors-title';

/*
 * E チームにお願いすること（見た目。モックにはないので、新規会員登録のエラーの概要（register-errors）と同じ見た目にそろえる）：
 *   ・review-errors（概要全体。エラーだと分かる色と、色だけに頼らない印や枠を付ける）
 *   ・review-errors__title（見出し）、__list（エラーの一覧）、__item（1 つ）、__link（入力欄へのリンク）、
 *     __label（項目名）、__message（エラーの文）
 *   ・フォーカスが移ったとき（:focus）に、枠が見えるようにする（tabindex="-1" なので、Tab キーでは止まらない）
 */
?>
<div
    class="review-errors"
    aria-labelledby="<?= h($titleId) ?>"
    tabindex="-1"
    <?= $useAutofocus ? 'autofocus' : '' ?>
    data-review-errors
>
    <h2 class="review-errors__title" id="<?= h($titleId) ?>">
        <?= h(rtrim(NoticeMessages::INVALID, '。')) ?>（<?= h((string)count($errorItems)) ?> か所）
    </h2>
    <ul class="review-errors__list">
        <?php foreach ($errorItems as $item) : ?>
            <?php
            // エラーの文（2 つ以上あるときは改行で区切る。admin_modal.php と同じ）
            $messageHtml = implode('<br>', array_map('h', $item['messages']));
            ?>
            <li class="review-errors__item">
                <?php if ($item['id'] !== '') : ?>
                    <a class="review-errors__link" href="#<?= h($item['id']) ?>">
                        <span class="review-errors__label"><?= h($item['label']) ?>：</span>
                        <span class="review-errors__message"><?= $messageHtml ?></span>
                    </a>
                <?php else : ?>
                    <span class="review-errors__message"><?= $messageHtml ?></span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
