<?php
/*
 * 【このファイルは？】
 * AI 相談の相談文の入力欄と「送信」ボタン。文字数、入力エラー、処理中の文字、処理に失敗したときの案内も表示する。
 * 設計書 SCR-005 の AI-004（相談文入力・送信）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|null $value 入力欄に最初に入れておく相談文（例：D チームが確かめた、URL の q。AI-006）。
 *   省略すると空。ただし errors か failure があるときは、送られてきた相談文を入れて、入力を失わないようにする
 * @var array<int|string, string>|string|null $errors 相談文の入力エラー（文字、または文字の配列）
 * @var string|bool|null $failure 相談の処理に失敗したとき（AI の障害、時間切れなど）に渡す。
 *   true なら決まった文を出す。別の文を出したいとき（例：1 日の利用回数の上限）は、その文を渡す。h() で囲んで表示する
 */

/*
 * 使い方（AI 相談画面のファイル templates/Pages/chat.php。相談を使えるときだけ、会話履歴の下に 1 つだけ置く）：
 *
 *    <?= $this->element('chat_form', [
 *        'value' => $chatInput ?? null,
 *        'errors' => $chatErrors ?? null,
 *        'failure' => $chatFailure ?? null,
 *    ]) ?>
 *
 * 【送る値】
 * ・POST /chat に、message（仮の名前。D チームと合わせる）を送る。相談文を URL に残さないため、GET では送らない（AI-006）。
 * ・#chat-latest は、会話履歴の最後のメッセージの id（chat_history.php）。JavaScript がなくても、送ったあとに回答の位置で開く。
 * ・必須で、500 文字まで（AI-004「入力条件」の初期値。上限は確定前。SCR-005 No.4）。画面にも required と maxlength を
 *   付けるが、使いやすくするためのもの。空白や改行だけの入力は required では止まらないので、正しさは D チームが確かめる。
 * ・文字数は、改行を 1 文字として数える。ブラウザーは改行を「\r\n」（2 文字）で送るので、D チームも
 *   「\n」にそろえてから数える（review_comment_input.php と同じ）。
 *
 * 【改行と送信】Enter キーは改行、送信は「送信」ボタンだけにする（AI-004「操作方法」）。
 * 日本語の変換を確定する Enter で、書きかけの文が送られるのを防ぐため。
 *
 * 【結果ごとの表示】
 * | 結果       | 入力欄       | 出すもの                                                     |
 * | 成功       | 空にする     | 会話履歴の最後に、相談文と回答（chat_message.php）           |
 * | 入力の誤り | そのまま残す | 入力欄の下に理由（errors）                                   |
 * | 処理の失敗 | そのまま残す | もう一度送る案内と、「条件でお店を探す」のリンク（failure）  |
 * 条件が分からなかったとき（AI-009）と、0 件のとき（AI-010）は、失敗ではなく回答として会話履歴に出す。
 */

// 入力欄の名前（仮）と、最大の文字数。D チームの入力チェックと同じ値にする。
$fieldName = 'message';
$maxLength = 500;

// id の先頭（data-error-prefix）。エラーの場所の id は「（先頭）-（項目名）-error」と決まっている（toast_region.php）。
$idPrefix = 'chat';
$inputId = $idPrefix . '-' . $fieldName;
$hintId = $inputId . '-hint';
$countId = $inputId . '-count';
$errorId = $inputId . '-error';

// エラーの文字を、文字の配列にそろえる。
$errorSource = isset($errors) && is_string($errors) ? [$errors] : ($errors ?? []);
$messages = is_array($errorSource)
    ? array_values(array_filter(
        $errorSource,
        fn(mixed $message): bool => is_string($message) && trim($message) !== '',
    ))
    : [];

$hasFailure = isset($failure) && ($failure === true || (is_string($failure) && trim($failure) !== ''));
$failureText = $hasFailure && is_string($failure)
    ? trim($failure)
    : '相談を処理できませんでした。入力した内容は残っています。もう一度「送信」を押すか、条件を選んで探してください。';

// 入っている相談文。成功したあとに同じ文が残ると二重に送りやすいので、送られてきた値は、失敗したときだけ使う。
$currentValue = $value ?? ($messages !== [] || $hasFailure ? $this->getRequest()->getData($fieldName) : null);
$currentText = is_string($currentValue) ? $currentValue : '';
$currentLength = mb_strlen(str_replace("\r\n", "\n", $currentText));

// 通常の検索の URL。search_view_switch.php の「リスト」と同じ。相談文は付けない（AI-012「個人情報」）。
$searchUrl = '/search';

/*
 * 【E チームへ：動き】data-async-form の共通の決まり（toast_region.php）のとおりに送る。このフォームだけの違い：
 * - 処理中：入力欄を readonly にし（disabled にすると値が送られない）、data-chat-status に data-loading-message の
 *   文字を入れる。data-chat-failure は hidden にする。終わったら、成否にかかわらず readonly を外し、文字を空にする。
 * - 成功：応答の data.html（<li> が 2 つ）を、[data-chat-messages] の最後に足す（chat_history.php）。
 *   入力欄とエラーを空にし、文字数を 0 にもどす。成功の通知は出さない（回答が会話履歴で読み上げられるため）。
 * - 入力の誤り：共通の決まりのとおり、入力欄の下に出して、入力欄へフォーカスを移す。
 * - 処理の失敗・通信の失敗・時間切れ：通知の代わりに、data-chat-failure の hidden を外す。
 *   応答に message があれば data-chat-failure-message に textContent で入れる。自動では送り直さない。
 * - 文字数の数え直しは、口コミのコメントと同じ data-char-count-* の目印で動く。
 * - Enter キーで送信する動きは付けない。
 * 【E チームへ：見た目（モック 05-chat.png の AI-004 の赤枠）】
 * - .chat-form（入力欄と送信ボタンを横に並べる。相談領域の一番下）、.chat-form__label、.chat-form__hint、
 *   .chat-form__textarea（最初は 2 行）、.chat-form__count、.chat-form__error（空のときは見えないようにする）、
 *   .chat-form__status（処理中の文字）、.chat-form__failure（失敗の案内）、.chat-form__submit（主操作のボタン）
 * - スマートフォンで文字入力のキーボードが出ても、入力欄と送信ボタンが隠れないようにする。
 */
?>
<?= $this->Form->create(null, [
    'url' => '/chat#chat-latest',
    'type' => 'post',
    'class' => 'chat-form',
    'data-async-form' => true,
    'data-error-prefix' => $idPrefix,
    'data-chat-form' => true,
]) ?>
    <div class="chat-form__failure" role="alert" data-chat-failure <?= $hasFailure ? '' : 'hidden' ?>>
        <p class="chat-form__failure-message" data-chat-failure-message><?= h($failureText) ?></p>
        <a class="chat-form__search-link" href="<?= $this->Url->build($searchUrl) ?>">条件でお店を探す</a>
    </div>
    <label class="chat-form__label" for="<?= h($inputId) ?>">相談内容（必須）</label>
    <p class="chat-form__hint" id="<?= h($hintId) ?>">
        <?= h($maxLength) ?> 文字以内で入力してください。Enter キーは改行です。送るときは「送信」ボタンを押してください。
    </p>
    <?= $this->Form->textarea($fieldName, [
        'id' => $inputId,
        'class' => 'chat-form__textarea',
        'value' => $currentText,
        'rows' => 2,
        'required' => true,
        'maxlength' => $maxLength,
        'placeholder' => '例：東京で小型犬とテラス席のあるお店',
        'aria-describedby' => implode(' ', [$hintId, $countId, $errorId]),
        'aria-invalid' => $messages !== [] ? 'true' : null,
        'autofocus' => $messages !== [],
        'data-char-count-input' => $countId,
    ]) ?>
    <p class="chat-form__count" id="<?= h($countId) ?>" data-char-count-max="<?= h($maxLength) ?>">
        <span data-char-count-current><?= h($currentLength) ?></span> / <?= h($maxLength) ?> 文字
    </p>
    <p class="chat-form__error" id="<?= h($errorId) ?>"><?= implode('<br>', array_map('h', $messages)) ?></p>
    <p
        class="chat-form__status"
        role="status"
        data-chat-status
        data-loading-message="お店を探しています…"
    ></p>
    <button type="submit" class="chat-form__submit" data-processing-label="送信中…">送信</button>
<?= $this->Form->end() ?>
