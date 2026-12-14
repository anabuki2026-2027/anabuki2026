<?php
/*
 * 【このファイルは？】
 * ログイン画面の、パスワードの入力欄。ラベル、ブラウザーの自動入力、項目ごとの入力エラーの表示を持つ。
 * 入力した文字は伏せ字で表示し、ログインに失敗して戻ったときも入力した値を戻さない。
 * 欄の近くに、伏せ字と表示を切りかえるボタンと、「パスワードを忘れた場合」（パスワード再設定へのリンク）も出す。
 * 設計書 SCR-007 の LOGIN-005（パスワード入力）と、LOGIN-006（パスワード表示切替・再設定導線）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var array<int|string, string>|string|null $errors パスワードの入力エラー（文字、または文字の配列）。
 *   省略すると、Form->create() に渡したもののエラーを使う（ログインのフォームは Entity がないので、ふつうは空）
 * @var string|null $redirect ログインしたあとに戻る画面のパス（例：/review?id=1001）。
 *   D チームが、許可する画面かどうかを確かめた値（LOGIN-002）を渡す。login_guide.php と同じ値。なければ null（省略してよい）
 */

/*
 * 使い方（ログイン画面のファイル。SCR-007。メールアドレスの入力欄のすぐ下に置く）：
 *
 *    <?= $this->Form->create(null) ?>
 *        <?= $this->element('login_email_input', ['errors' => $emailErrors ?? null]) ?>
 *        <?= $this->element('login_password_input', [
 *            'errors' => $passwordErrors ?? null,
 *            'redirect' => $redirect,
 *        ]) ?>
 *        （この下に、ログインのボタン（LOGIN-007））
 *    <?= $this->Form->end() ?>
 *
 * ・画面のファイルの場所、フォームの送り先、変数名（$passwordErrors・$redirect）は仮。D チームと決まったら合わせる。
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
 * ・type="password" なので、最初は伏せ字で表示する（LOGIN-005「表示」）。
 * ・ログインに失敗して戻ったときも、入力したパスワードは戻さない（LOGIN-005「再表示」）。value はいつも空にする。
 *   HTML にパスワードを書き出さないので、画面のソースやブラウザーの保存したページにも残らない。
 *
 * 【表示の切りかえ（LOGIN-006）】
 * ・切りかえは JavaScript でしかできないので、ボタンは hidden で出しておき、E チームの JavaScript が hidden を外す
 *   （review_report_action.php の「通報する」と同じ。JavaScript が動かないときに、押しても何も起きないボタンを見せないため）。
 *   JavaScript が動かなくても、伏せ字のままログインはできる。
 * ・ボタンは <button type="button"> なので、キーボード（Tab で移って Enter・スペース）とタッチで押せる（LOGIN-006「完成条件」）。
 *   type="button" なので、押してもフォームは送られない。
 * ・今の状態は aria-pressed で伝える（false：伏せ字、true：表示中）。ボタンの名前は「パスワードを表示」のまま変えない
 *   （aria-pressed のボタンは、名前を変えると「押されている」の意味が逆に聞こえるため）。
 *   読み上げソフトは「パスワードを表示、切り替えボタン、押されています」のように読む。
 * ・切りかえたことは、role="status" の場所に文を入れて読み上げる（LOGIN-006「状態通知」）。
 *   入れる文は、この部品の data-password-status-shown・data-password-status-hidden に書いている（文は C が管理する）。
 *
 * 【パスワードを忘れた場合（LOGIN-006「再設定」「遷移先引継ぎ」）】
 * ・パスワード再設定（SCR-009）へのリンク。URL は仮（チーム横断 提案事項の /password/forgot。SCR-009 の URL は未決定）。
 * ・戻り先（$redirect）があるときは、リンクに redirect として付けて、再設定のあとにログイン画面へ戻ったときに引き継げるようにする。
 *   「/」で始まるサイト内のパスだけを付け、「//」や「/\」で始まるもの（外部サイトになるもの）は付けない。
 *   これは念のための確かめで、戻り先が許可する画面かどうかは、D チームが確かめる（LOGIN-002）。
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
$statusId = $inputId . '-status';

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

// パスワード再設定の URL（仮。SCR-009）。サイト内のパスの戻り先だけを redirect として引き継ぐ。
$redirectText = isset($redirect) && is_string($redirect) ? trim($redirect) : '';
$isSitePath = str_starts_with($redirectText, '/')
    && !str_starts_with($redirectText, '//')
    && !str_starts_with($redirectText, '/\\');
$forgotUrl = '/password/forgot';
if ($isSitePath) {
    $forgotUrl .= '?' . http_build_query(['redirect' => $redirectText]);
}

/*
 * E チームにお願いすること：
 * 【見た目】モック 07-login.png の LOGIN-005 の赤枠（切りかえのボタンと再設定のリンクは、モックにはない）
 *   ・メールアドレスの欄（login_email_input.php）と同じ login-field の目印を使っている。
 *     login-field--password は、パスワードの欄の目印
 *   ・PC ではメールアドレスの欄と横に並べ、スマートフォンでは 1 列にする（SCR-007「4. レスポンシブ表示」）
 *   ・通常・フォーカス・エラーの見た目は、メールアドレスの欄と同じにする
 *   ・login-field__control（入力欄とボタンのまとまり）、login-field__toggle（切りかえのボタン。入力欄の右端に重ねるなど）。
 *     [aria-pressed="true"] のときは、目のアイコンに斜線を入れるなど、今の状態が見て分かるようにする。
 *     タッチで押しやすい大きさ（44px 四方くらい）にする（LOGIN-006「表示切替と再設定導線を認識しやすく設計する」）
 *   ・login-field__forgot（「パスワードを忘れた場合」のリンク。入力欄の下）
 *   ・login-field__status は読み上げ用（visually-hidden）なので、画面には出さない
 * 【JavaScript】
 *   ・[data-password-toggle] のボタンの hidden を外す
 *   ・ボタンを押したら、aria-controls の入力欄の type を password ⇔ text で切りかえ、aria-pressed を false ⇔ true にする。
 *     [data-password-status] の中身を、表示にしたら data-password-status-shown、伏せ字に戻したら
 *     data-password-status-hidden の文にする
 *   ・フォームを送るときと、「戻る」でページが表示し直されたとき（pageshow）は、伏せ字（type="password"・
 *     aria-pressed="false"）に戻す。表示のまま送ると、ブラウザーが入力の履歴としてパスワードを残すことがあるため
 *   ・切りかえたあとも、入力欄の文字と、文字を入れる位置（カーソル）が変わらないようにする
 */
?>
<div class="login-field login-field--password">
    <label class="login-field__label" for="<?= h($inputId) ?>">パスワード</label>
    <div class="login-field__control">
        <?= $this->Form->password($fieldName, [
            'id' => $inputId,
            'class' => 'login-field__input',
            'value' => '',
            'required' => true,
            'autocomplete' => 'current-password',
            'aria-describedby' => $errorId,
            'aria-invalid' => $messages !== [] ? 'true' : null,
        ]) ?>
        <button
            type="button"
            class="login-field__toggle"
            aria-controls="<?= h($inputId) ?>"
            aria-pressed="false"
            data-password-toggle
            hidden
        >
            <span class="visually-hidden">パスワードを</span>表示
        </button>
    </div>
    <p class="login-field__error" id="<?= h($errorId) ?>"><?= $errorHtml ?></p>
    <p
        class="login-field__status visually-hidden"
        id="<?= h($statusId) ?>"
        role="status"
        data-password-status
        data-password-status-shown="パスワードを表示しています。"
        data-password-status-hidden="パスワードを伏せ字に戻しました。"
    ></p>
    <p class="login-field__forgot">
        <a href="<?= $this->Url->build($forgotUrl) ?>">パスワードを忘れた場合</a>
    </p>
</div>
