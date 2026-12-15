<?php
/*
 * 【このファイルは？】
 * ログイン画面の、メールアドレスの入力欄。ラベル、ブラウザーの自動入力、項目ごとの入力エラーの表示を持つ。
 * 設計書 SCR-007 の LOGIN-003（メールアドレス入力）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|null $value 入っているメールアドレス。省略すると、送られてきた値（ログインに失敗して戻ったとき）を使う
 * @var array<int|string, string>|string|null $errors メールアドレスの入力エラー（文字、または文字の配列）。
 *   省略すると、Form->create() に渡したもののエラーを使う（ログインのフォームは Entity がないので、ふつうは空）
 */

/*
 * 使い方（ログイン画面のファイル。SCR-007。ログインのフォームの一番上に置く）：
 *
 *    <?= $this->Form->create(null) ?>
 *        <?= $this->element('login_email_input', ['errors' => $emailErrors ?? null]) ?>
 *        （この下に、パスワードの入力欄（LOGIN-005）と、ログインのボタン（LOGIN-007））
 *    <?= $this->Form->end() ?>
 *
 * ・画面のファイルの場所、フォームの送り先、変数名（$emailErrors）は仮。D チームと決まったら合わせる。
 *
 * 【送る値】
 * ・入力欄の名前は email（仮。CakePHP の Authentication で、ログインに使う項目としてよく使われる名前）。
 *   B・D チームの項目名が決まったら、下の $fieldName を書きかえる。
 * ・必須、メールアドレスの形、254 文字まで（LOGIN-003「入力条件」。文字数はチーム横断 提案事項の案で、
 *   新規会員登録（SCR-008）と同じ値にする）。画面にも type="email"・required・maxlength を付けるので、
 *   未入力や形の違いは、送る前にブラウザーが止める。ただし送る値は書きかえられるので、
 *   正しさは必ずサーバーで確かめる（D・B チーム。LOGIN-003「画面とサーバーで拒否する」）。
 * ・前後の空白を除く、小文字にそろえるなどの正規化は、B チームの担当（LOGIN-003・LOGIN-004）。画面では値を変えない。
 *
 * 【自動入力】
 * ・autocomplete="username" を付ける。ブラウザーやパスワード管理ソフトが、保存したログイン用のメールアドレスを
 *   入れられるようにするため（LOGIN-003「自動入力」）。メールアドレスでログインする画面でも、
 *   ログインの ID の欄は username にするのが決まり（HTML の仕様）。
 * ・スマートフォンで、先頭が勝手に大文字になったり、つづりの直しが出たりしないよう、
 *   autocapitalize="none" と spellcheck="false" を付ける。
 *
 * 【入力エラー】
 * ・この欄に出すのは、未入力と形の違い（「メールアドレスの形で入力してください」など）だけ（LOGIN-003「エラー時」）。
 * ・メールアドレスが登録されているかどうかは、この欄だけで明かさない（LOGIN-003・LOGIN-004）。
 *   「登録されていません」のような文はここに出さず、パスワードの違いと同じ共通の文を、フォームの中に出す
 *   （LOGIN-007。D チームの担当）。そのときは、この欄の errors は空にする。
 * ・ログインに失敗して戻ったときは、入力したメールアドレスを残す（LOGIN-003「前回入力」）。
 *   パスワードは残さない（LOGIN-005。パスワードの欄の担当）。
 */

// 入力欄の名前（仮。B・D チームの項目名と合わせる）と、最大の文字数（LOGIN-003。新規会員登録と同じ値。チーム横断 提案事項の案）
$fieldName = 'email';
$maxLength = 254;

$inputId = 'login-email';
$errorId = $inputId . '-error';

// 入っているメールアドレス。value を渡されなければ、FormHelper が使う値（送られてきた値）を使う。
$currentValue = isset($value) ? $value : $this->Form->getSourceValue($fieldName);
$currentText = is_string($currentValue) ? $currentValue : '';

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
 * E チームにお願いすること（見た目。モック 07-login.png の LOGIN-003 の赤枠）：
 *   ・login-field（欄全体）、login-field--email（メールアドレスの欄の目印）、login-field__label（「メールアドレス」）、
 *     login-field__input（入力欄。PC ではパスワードの欄と横に並べ、スマートフォンでは 1 列にする。SCR-007「4. レスポンシブ表示」）
 *   ・通常・フォーカス・エラーの 3 つの状態（LOGIN-003 の E の担当）。エラーのときは [aria-invalid="true"] の入力欄を、
 *     色だけでなく枠や印でも分かるようにする
 *   ・login-field__error（エラー。空のときは見えないようにする（:empty））
 *   ・パスワードの欄（LOGIN-005）も、同じ login-field の目印を使う予定
 */
?>
<div class="login-field login-field--email">
    <label class="login-field__label" for="<?= h($inputId) ?>">メールアドレス</label>
    <?= $this->Form->email($fieldName, [
        'id' => $inputId,
        'class' => 'login-field__input',
        'value' => $currentText,
        'required' => true,
        'maxlength' => $maxLength,
        'autocomplete' => 'username',
        'autocapitalize' => 'none',
        'spellcheck' => 'false',
        'aria-describedby' => $errorId,
        'aria-invalid' => $messages !== [] ? 'true' : null,
    ]) ?>
    <p class="login-field__error" id="<?= h($errorId) ?>"><?= $errorHtml ?></p>
</div>
