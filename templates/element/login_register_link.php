<?php
/*
 * 【このファイルは？】
 * ログイン画面の下部に出す、新規会員登録への案内（「アカウントをお持ちでない方」と「新規会員登録」のリンク）。
 * ログインしたあとに戻る画面（戻り先）があれば、新規会員登録の画面へ引き継ぐ。ログインしていないときだけ出す。
 * 設計書 SCR-007 の LOGIN-012（新規会員登録画面への遷移）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|null $redirect ログインしたあとに戻る画面のパス（例：/review?id=1001）。
 *   D チームが、許可する画面かどうかを確かめた値（LOGIN-002）を渡す。login_guide.php と同じ値。なければ null（省略してよい）
 * @var int|null $headingLevel 見出し「アカウントをお持ちでない方」の段（2～6）。省略すると 2
 *   （ログイン画面の h1「ログイン」の下で、ログインのフォームの見出しと同じ段）
 */

/*
 * 使い方（ログイン画面のファイル。SCR-007。ログインのフォームの下（フォームの外）に置く）：
 *
 *    <?= $this->element('login_guide', ['redirect' => $redirect]) ?>
 *    <?= $this->Form->create(null) ?>
 *        （メールアドレス・パスワードの入力欄と、ログインのボタン）
 *    <?= $this->Form->end() ?>
 *    <?= $this->element('login_register_link', ['redirect' => $redirect]) ?>
 *
 * ・画面のファイルの場所と、変数名（$redirect）は仮。D チームと決まったら合わせる。
 *
 * 【リンク先】
 * ・新規会員登録（SCR-008）の URL は仮（チーム横断 提案事項の /register。D チームと合意前）。
 * ・戻り先（$redirect）があるときは、リンクに redirect として付ける（LOGIN-012「遷移元」）。
 *   登録が終わったあとに、元の操作（口コミの投稿など）へ戻れるようにするため（LOGIN-012「完成条件」）。
 *   「/」で始まるサイト内のパスだけを付け、「//」や「/\」で始まるもの（外部サイトになるもの）は付けない
 *   （login_password_input.php の「パスワードを忘れた場合」と同じ）。これは念のための確かめで、
 *   戻り先が許可する画面かどうかは、D チームが確かめる（LOGIN-002、SCR-008 の登録後の戻り先）。
 *
 * 【表示の条件】
 * ・ログインしていないときだけ出す（LOGIN-012「表示条件」）。ログインしているときは何も出さない。
 *   ログインしているかどうかは、header.php と同じく、ログインの仕組みが入れる identity だけで判断する（COM-005）。
 *
 * 【文】
 * ・モック 07-login.png の「カテゴリ（飼育者・非飼育者・犬アレルギー・有識者）を選んで登録できます。」は、
 *   「専門家」と「有識者」のどちらの名前にするかが決まっていない（teamC_未決定事項）ので、その名前を出さない形にした。
 *   名前が決まったら、区分を全部並べる形に戻してもよい。
 * ・ボタンの文字は、設計書 LOGIN-012 の「新規会員登録」にした（モックは「新規登録」）。
 */

// ログインしているときは何も出さない（ログインの仕組みが入れる identity で判断する。header.php と同じ）。
if ($this->getRequest()->getAttribute('identity') !== null) {
    return;
}

$headingLevelValue = isset($headingLevel) && is_int($headingLevel) && $headingLevel >= 2 && $headingLevel <= 6
    ? $headingLevel
    : 2;
$headingTag = 'h' . $headingLevelValue;
$headingId = 'login-register-title';

// 新規会員登録の URL（仮。SCR-008）。サイト内のパスの戻り先だけを redirect として引き継ぐ。
$redirectText = isset($redirect) && is_string($redirect) ? trim($redirect) : '';
$isSitePath = str_starts_with($redirectText, '/')
    && !str_starts_with($redirectText, '//')
    && !str_starts_with($redirectText, '/\\');
$registerUrl = '/register';
if ($isSitePath) {
    $registerUrl .= '?' . http_build_query(['redirect' => $redirectText]);
}

/*
 * E チームにお願いすること（見た目。モック 07-login.png の LOGIN-012 の赤枠）：
 *   ・login-register（案内全体。ログインのフォームの下の、色の付いた帯。PC では文とボタンを横に並べ、
 *     スマートフォンでは縦に並べる。SCR-007「4. レスポンシブ表示」）
 *   ・login-register__title（「アカウントをお持ちでない方」）、login-register__lead（説明の文）
 *   ・login-register__link（「新規会員登録」のボタン。モックでは、人の形に「＋」のアイコンが付いた濃い色のボタン）。
 *     ログインのボタンと見分けられるようにする
 */
?>
<section class="login-register" aria-labelledby="<?= h($headingId) ?>">
    <<?= $headingTag ?> class="login-register__title" id="<?= h($headingId) ?>">アカウントをお持ちでない方</<?= $headingTag ?>>
    <p class="login-register__lead">飼育者・非飼育者・犬アレルギーなどの区分を選んで、会員登録ができます。</p>
    <a class="login-register__link" href="<?= $this->Url->build($registerUrl) ?>">新規会員登録</a>
</section>
