<?php
/*
 * 【このファイルは？】
 * 口コミのコメント（施設の利用状況、雰囲気、犬の同伴条件の実際など）の入力欄。
 * 書く内容の案内、注意事項、文字数、入力エラーも表示する。設計書 SCR-013 の REV-010（コメント入力・検証）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|null $value 入っているコメント。省略すると、Form->create() に渡した Entity の値
 *   （新しい投稿なら空、編集なら保存済みのコメント、入力エラーで戻ったときは送られてきた値）を使う（REV-010「初期値」）
 * @var array<int|string, string>|string|null $errors コメントのエラー（文字、または文字の配列）。
 *   省略すると、Form->create() に渡した Entity のエラー（B チームの入力チェックの結果）を使う
 */

/*
 * 使い方（口コミ投稿・編集の画面ファイル。SCR-013。フォームの中の、総合評価の入力欄の下に置く。REV-010「配置場所」）：
 *
 *    <?= $this->Form->create($review) ?>
 *        <?= $this->element('review_rating_input') ?>
 *        <?= $this->element('review_comment_input') ?>
 *        （この下に、キャンセル・投稿のボタン）
 *    <?= $this->Form->end() ?>
 *
 * value と errors を渡すのは、確認用のページなど、Entity がないときだけでよい（review_rating_input.php と同じ）。
 *
 * 【送る値】
 * ・入力欄の名前は body（仮。口コミのカード review_card.php の本文と同じ名前）。
 *   B・F チームの項目名が決まったら、下の $fieldName を書きかえる。
 * ・必須で、1000 文字まで（REV-010「入力条件」）。画面にも required と maxlength を付けるが、これは使いやすくするため。
 *   送る値は書きかえられるので、正しさは必ず B チームの入力チェックで確かめる（REV-010「完成条件」）。
 * ・空白や改行だけのコメントも「未入力」として止めてもらう（required は空白だけの入力を止めないため。B チームの入力チェック）。
 *
 * 【文字数の数え方】（専門家コメントの expert_comment_input.php と同じ）
 * ・この部品が最初に出す文字数は、改行を 1 文字として数える（ブラウザーの maxlength と同じ数え方）。
 * ・ブラウザーは改行を「\r\n」（2 文字）で送るので、B チームの入力チェックでも、改行を「\n」にそろえてから数えてもらう。
 *   そうしないと、画面では 1000 文字に収まっているのに、保存のときに「多すぎる」となることがある。
 * ・入力に合わせて文字数を数え直すのは、E チームの JavaScript にお願いする。目印は専門家コメントと同じ
 *   data-char-count-* なので、同じ JavaScript で動く。
 *   JavaScript がなくても、maxlength で 1000 文字より多くは入らず、送ったあとに B チームのエラーが出る。
 *
 * 【注意事項（REV-010「注意表示」）】
 * ・個人情報と、第三者を傷つける内容を書かないよう案内する。モック 17-review-general.png の文を元にした。
 * ・禁止事項のくわしい中身（URL・宣伝などの扱い）は、まだ決まっていない（SCR-013 No.5。チーム横断 提案事項、A・D と合意前）。
 *   決まったら、この文に足す。
 */

// 入力欄の名前（仮。B・F チームの項目名と合わせる）と、最大の文字数（REV-010「1000 文字以内」。B チームの入力チェックと同じ値）
$fieldName = 'body';
$maxLength = 1000;

$inputId = 'review-comment';
$hintId = $inputId . '-hint';
$noteId = $inputId . '-note';
$countId = $inputId . '-count';
$errorId = $inputId . '-error';

// 書く内容の案内（REV-010「操作方法」）。文の間に空白が入らないように、1 つの文字列にする。
$hintText = '施設の雰囲気や利用したときの様子、犬の同伴条件の実際などを、' . $maxLength . ' 文字以内で書いてください。';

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
 * 【見た目】モック 17-review-general.png の「コメント」の欄（専門家コメントの expert-comment と、同じ見た目にそろえる）
 *   ・review-comment（欄全体）、__label（「コメント（必須）」）、__hint（書く内容の案内）、__note（注意事項）
 *   ・review-comment__textarea（入力欄。横幅いっぱい。モックでは 4～5 行ほどの高さ）
 *   ・review-comment__count（「〇 / 1000 文字」。入力欄の右下）。上限に近い・超えたときの見た目は expert-comment と同じに
 *   ・review-comment__error（エラー。空のときは見えないようにする（:empty））。
 *     エラーがあるときは [aria-invalid="true"] の入力欄を、色だけでなく枠や印でも分かるようにする
 * 【JavaScript】文字数を入力に合わせて数え直す（専門家コメントと同じ data-char-count-* の目印。同じ処理で動く）
 */
?>
<div class="review-comment" data-review-comment>
    <label class="review-comment__label" for="<?= h($inputId) ?>">コメント（必須）</label>
    <p class="review-comment__hint" id="<?= h($hintId) ?>"><?= h($hintText) ?></p>
    <p class="review-comment__note" id="<?= h($noteId) ?>">個人名などの個人情報や、ほかの人を傷つける内容は書かないでください。</p>
    <?= $this->Form->textarea($fieldName, [
        'id' => $inputId,
        'class' => 'review-comment__textarea',
        'value' => $currentText,
        'rows' => 5,
        'required' => true,
        'maxlength' => $maxLength,
        'placeholder' => '例：テラス席は日陰が多く、夏でも休みやすかったです。',
        'aria-describedby' => implode(' ', [$hintId, $noteId, $countId, $errorId]),
        'aria-invalid' => $messages !== [] ? 'true' : null,
        'data-char-count-input' => $countId,
    ]) ?>
    <p class="review-comment__count" id="<?= h($countId) ?>" data-char-count-max="<?= h($maxLength) ?>">
        <span data-char-count-current><?= h($currentLength) ?></span> / <?= h($maxLength) ?> 文字
    </p>
    <p class="review-comment__error" id="<?= h($errorId) ?>"><?= $errorHtml ?></p>
</div>
