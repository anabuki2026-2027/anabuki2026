<?php
/*
 * 【このファイルは？】
 * 専門家評価の、専門家コメント（評価の根拠や、施設を利用するときの注意点）の入力欄。
 * 書く内容の案内、注意事項、文字数、入力エラーも表示する。設計書 SCR-015 の EXP-007（専門家コメント入力）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|null $value 入っているコメント。省略すると、Form->create() に渡した Entity の値
 *   （入力エラーで戻ったときは、送られてきた値）を使う
 * @var array<int|string, string>|string|null $errors コメントのエラー（文字、または文字の配列）。
 *   省略すると、Form->create() に渡した Entity のエラー（B チームの入力チェックの結果）を使う
 */

/*
 * 使い方（専門家評価の画面ファイル。SCR-015。フォームの中の、5 観点の入力欄の下に置く）：
 *
 *    <?= $this->Form->create($expertReview) ?>
 *        <?= $this->element('expert_viewpoint_inputs') ?>
 *        <?= $this->element('expert_comment_input') ?>
 *        （この下に、キャンセル・投稿のボタン）
 *    <?= $this->Form->end() ?>
 *
 * value と errors を渡すのは、確認用のページなど、Entity がないときだけでよい（expert_viewpoint_inputs.php と同じ）。
 *
 * 【送る値】
 * ・入力欄の名前は body（仮。専門家評価のカード expert_review_card.php の「専門家コメント」と同じ名前）。
 *   B・F チームの項目名が決まったら、下の $fieldName を書きかえる。
 * ・必須で、1000 文字まで（EXP-007「入力条件」）。画面にも required と maxlength を付けるが、これは使いやすくするため。
 *   送る値は書きかえられるので、正しさは必ず B チームの入力チェックで確かめる。
 *
 * 【文字数の数え方】
 * ・この部品が最初に出す文字数は、改行を 1 文字として数える（ブラウザーの maxlength と同じ数え方）。
 * ・ブラウザーは改行を「\r\n」（2 文字）で送るので、B チームの入力チェックでも、改行を「\n」にそろえてから数えてもらう。
 *   そうしないと、画面では 1000 文字に収まっているのに、保存のときに「多すぎる」となることがある。
 * ・入力に合わせて文字数を数え直すのは、E チームの JavaScript にお願いする（下の「E チームにお願いすること」）。
 *   JavaScript がなくても、maxlength で 1000 文字より多くは入らず、送ったあとに B チームのエラーが出る。
 */

// 入力欄の名前（仮。B・F チームの項目名と合わせる）と、最大の文字数（EXP-007「1000 文字以内」。B チームの入力チェックと同じ値）
$fieldName = 'body';
$maxLength = 1000;

$inputId = 'expert-comment';
$hintId = $inputId . '-hint';
$noteId = $inputId . '-note';
$countId = $inputId . '-count';
$errorId = $inputId . '-error';

// 入っているコメント。value を渡されなければ、FormHelper が使う値（送られてきた値か、Entity の値）を使う。
$currentValue = isset($value) ? $value : $this->Form->getSourceValue($fieldName);
$currentText = is_string($currentValue) ? $currentValue : '';
$currentLength = mb_strlen(str_replace("\r\n", "\n", $currentText));

// エラーの文字を、文字の配列にそろえる（Entity の getErrors() は ['_required' => '文', ...] の形）。
$errorSource = isset($errors) ? $errors : $this->Form->context()->error($fieldName);
if (is_string($errorSource)) {
    $errorSource = [$errorSource];
}
$messages = is_array($errorSource)
    ? array_values(array_filter(
        $errorSource,
        fn(mixed $message): bool => is_string($message) && trim($message) !== '',
    ))
    : [];
$errorHtml = implode('<br>', array_map('h', $messages));

/*
 * E チームにお願いすること：
 * 【見た目】モック 20-review-expert.png の「コメント」の欄
 *   ・expert-comment（欄全体）、__label（「専門家コメント（必須）」）、__hint（書く内容の案内）、__note（注意事項）
 *   ・expert-comment__textarea（入力欄。横幅いっぱい。モックでは 4～5 行ほどの高さ）
 *   ・expert-comment__count（「〇 / 1000 文字」。入力欄の右下）。上限に近い・超えたときの見た目は E チームで決める
 *   ・expert-comment__error（エラー。空のときは見えないようにする（:empty））。
 *     エラーがあるときは [aria-invalid="true"] の入力欄を、色だけでなく枠や印でも分かるようにする
 * 【JavaScript】文字数を入力に合わせて数え直す
 *   ・[data-char-count-input] の入力欄に文字が入るたびに、[data-char-count-current] の数を書きかえる。
 *     入力欄と数の表示は、data-char-count-input の値（数の表示の id）で結び付けている。最大は data-char-count-max
 *   ・数えるときは、改行を 1 文字にする（「\r\n」を「\n」にしてから数える）
 *   ・読み上げソフトが入力のたびに数を読み上げると、うるさくて入力のじゃまになる。読み上げは、
 *     上限に近づいたとき（例：残り 50 文字）だけにするなど、E チームで決める
 */
?>
<div class="expert-comment" data-expert-comment>
    <label class="expert-comment__label" for="<?= h($inputId) ?>">専門家コメント（必須）</label>
    <p class="expert-comment__hint" id="<?= h($hintId) ?>">
        評価の根拠や、施設を利用するときの注意点を、<?= h($maxLength) ?> 文字以内で書いてください。
        安全・衛生・設備・対応など、利用する人の役に立つ内容をお願いします。
    </p>
    <p class="expert-comment__note" id="<?= h($noteId) ?>">
        個人名などの個人情報、確かめていないことの断定、不適切な表現は書かないでください。
    </p>
    <?= $this->Form->textarea($fieldName, [
        'id' => $inputId,
        'class' => 'expert-comment__textarea',
        'value' => $currentText,
        'rows' => 5,
        'required' => true,
        'maxlength' => $maxLength,
        'placeholder' => '例：入口から席までの通路に段差がなく、リードを短く持てば犬と安全に移動できました。',
        'aria-describedby' => implode(' ', [$hintId, $noteId, $countId, $errorId]),
        'aria-invalid' => $messages !== [] ? 'true' : null,
        'data-char-count-input' => $countId,
    ]) ?>
    <p class="expert-comment__count" id="<?= h($countId) ?>" data-char-count-max="<?= h($maxLength) ?>">
        <span data-char-count-current><?= h($currentLength) ?></span> / <?= h($maxLength) ?> 文字
    </p>
    <p class="expert-comment__error" id="<?= h($errorId) ?>"><?= $errorHtml ?></p>
</div>
