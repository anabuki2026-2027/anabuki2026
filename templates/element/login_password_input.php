<?php
/*
 * 【このファイルは？】
 * ログイン画面の、パスワードの入力欄。ラベル、ブラウザーの自動入力、項目ごとの入力エラーの表示を持つ。
 * 入力した文字は伏せ字で表示し、ログインに失敗して戻ったときも入力した値を戻さない。
 * 設計書 SCR-007 の LOGIN-005（パスワード入力）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var array<int|string, string>|string|null $errors パスワードの入力エラー（文字、または文字の配列）。
 *   省略すると、Form->create() に渡したもののエラーを使う（ログインのフォームは Entity がないので、ふつうは空）
 */

/*
 * 使い方（ログイン画面のファイル。SCR-007。メールアドレスの入力欄のすぐ下に置く）：
 *
 *    <?= $this->Form->create(null) ?>
 *        <?= $this->element('login_email_input', ['errors' => $emailErrors ?? null]) ?>
 *        <?= $this->element('login_password_input', ['errors' => $passwordErrors ?? null]) ?>
 *        （この下に、ログインのボタン（LOGIN-007））
 *    <?= $this->Form->end() ?>
 *
 * ・画面のファイルの場所、フォームの送り先、変数名（$passwordErrors）は仮。D チームと決まったら合わせる。
 *
 * 【送る値】
 * ・入力欄の名前は password（仮。CakePHP の Authentication で、パスワードの項目の標準の名前）。
 *   B・D チームの項目名が決まったら、下の $fieldName を書きかえる。
 * ・必須（LOGIN-005「入力条件」）。画面にも required を付けるので、空のときは送る前にブラウザーが止める。
 *   ただし送る値は書きかえられるので、サーバーでも必ず確かめる（D・B チーム）。
 * ・ログインのときは、入力した文字を勝手に変えたり、削ったりしない（LOGIN-005「入力条件」）。
 *   そのため、maxlength・minlength は付けない。maxlength を付けると、長いパスワードを貼り付けたときに、
 *   ブラウザーが知らせずに後ろを切ってしまうため。
 *   パスワードの規則（チーム横断 提案事項の案：10 文字以上、72 バイト以下）は、登録や再設定のときに確かめるもので、
 *   ログインの画面では止めない（規則が変わる前に登録した人も、ログインできるようにするため）。
 *
 * 【伏せ字と、値を戻さないこと】
 * ・type="password" なので、最初は伏せ字で表示する（LOGIN-005「表示」）。表示・伏せ字を切りかえるボタンは、
 *   LOGIN-006（別の Issue）で、この欄の近くに足す。
 * ・ログインに失敗して戻ったときも、入力したパスワードは戻さない（LOGIN-005「再表示」）。value はいつも空にする。
 *   HTML にパスワードを書き出さないので、画面のソースやブラウザーの保存したページにも残らない。
 *
 * 【自動入力】
 * ・autocomplete="current-password" を付ける。ブラウザーやパスワード管理ソフトが、保存したパスワードを
 *   入れられるようにするため（LOGIN-005「自動入力」）。新しいパスワードを作る画面（新規会員登録・再設定）は
 *   new-password にするので、まちがえないようにする。
 *
 * 【入力エラー】
 * ・この欄に出すのは、未入力のエラーだけ。パスワードが違うときは、メールアドレスがないときと同じ共通の文を、
 *   フォームの中に出す（LOGIN-004・LOGIN-007。D チームの担当）。そのときは、この欄の errors は空にする。
 * ・モック 07-login.png の「デモのため照合しません」は、デモ用の文なので出さない（SCR-007「5.」No.1）。
 */

// 入力欄の名前（仮。B・D チームの項目名と合わせる）
$fieldName = 'password';

$inputId = 'login-password';
$errorId = $inputId . '-error';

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
 * E チームにお願いすること（見た目。モック 07-login.png の LOGIN-005 の赤枠）：
 *   ・メールアドレスの欄（login_email_input.php）と同じ login-field の目印を使っている。
 *     login-field--password は、パスワードの欄の目印
 *   ・PC ではメールアドレスの欄と横に並べ、スマートフォンでは 1 列にする（SCR-007「4. レスポンシブ表示」）
 *   ・通常・フォーカス・エラーの見た目は、メールアドレスの欄と同じにする
 */
?>
<div class="login-field login-field--password">
    <label class="login-field__label" for="<?= h($inputId) ?>">パスワード</label>
    <?= $this->Form->password($fieldName, [
        'id' => $inputId,
        'class' => 'login-field__input',
        'value' => '',
        'required' => true,
        'autocomplete' => 'current-password',
        'aria-describedby' => $errorId,
        'aria-invalid' => $messages !== [] ? 'true' : null,
    ]) ?>
    <p class="login-field__error" id="<?= h($errorId) ?>"><?= $errorHtml ?></p>
</div>
