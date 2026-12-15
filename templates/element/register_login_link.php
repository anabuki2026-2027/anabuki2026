<?php
/*
 * 【このファイルは？】
 * 新規会員登録画面の下部に出す、ログイン画面への案内（「すでにアカウントをお持ちの方はログイン」のリンク）。
 * 登録とメール確認が済んだあとに戻る画面（戻り先）があれば、ログイン画面へ引き継ぐ。ログインしていないときだけ出す。
 * 設計書 SCR-008 の REG-015（既存会員ログイン画面への遷移）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|null $redirect 戻る画面のパス（例：/review?id=1001）。
 *   D チームが、許可する画面かどうかを確かめた値（REG-002）を渡す。register_guide.php と同じ値。なければ null（省略してよい）
 */

/*
 * 使い方（新規会員登録画面のファイル。SCR-008。登録のボタンの下に置く。フォームの外でも中でもよい）：
 *
 *    <?= $this->Form->create($user) ?>
 *        （入力欄と、登録のボタン（REG-011））
 *    <?= $this->Form->end() ?>
 *    <?= $this->element('register_login_link', ['redirect' => $redirect]) ?>
 *
 * ・画面のファイルの場所と、変数名（$redirect）は仮。D チームと決まったら合わせる。
 *
 * 【リンク先】
 * ・ログイン画面（SCR-007）の URL は仮（チーム横断 提案事項の /login。header.php などと同じ。D チームと合意前）。
 * ・戻り先（$redirect）があるときは、リンクに redirect として付ける（REG-015「遷移元：検証済みの遷移先をログイン画面へ引き継ぐ」）。
 *   ログインしたあとに、元の操作（口コミの投稿など）へ戻れるようにするため（REG-015「完成条件」）。
 *   URL の名前 redirect は、ログイン画面の部品（login_register_link.php など）と同じ（仮。チーム横断 X-17）。
 * ・「/」で始まるサイト内のパスだけを付け、「//」や「/\」で始まるもの（外部サイトになるもの）は付けない
 *   （login_register_link.php と同じ）。これは念のための確かめで、戻り先が許可する画面かどうかは、
 *   D チームが確かめる（REG-002・LOGIN-002）。
 *
 * 【表示の条件】
 * ・ログインしていないときだけ出す（REG-015「表示条件」）。ログインしているときは何も出さない。
 *   ログインしているかどうかは、header.php と同じく、ログインの仕組みが入れる identity だけで判断する（COM-005）。
 *
 * 【文】
 * ・モック 08-register.png の「すでにアカウントをお持ちの方はログイン」をそのまま使い、文全体をリンクにした
 *   （「ログイン」だけをリンクにすると、押せる場所が小さくなるため）。
 */

// ログインしているときは何も出さない（ログインの仕組みが入れる identity で判断する。header.php と同じ）。
if ($this->getRequest()->getAttribute('identity') !== null) {
    return;
}

// ログイン画面の URL（仮。SCR-007）。サイト内のパスの戻り先だけを redirect として引き継ぐ。
$redirectText = isset($redirect) && is_string($redirect) ? trim($redirect) : '';
$isSitePath = str_starts_with($redirectText, '/')
    && !str_starts_with($redirectText, '//')
    && !str_starts_with($redirectText, '/\\');
$loginUrl = '/login';
if ($isSitePath) {
    $loginUrl .= '?' . http_build_query(['redirect' => $redirectText]);
}

/*
 * E チームにお願いすること（見た目。モック 08-register.png の REG-015 の赤枠）：
 *   ・register-login（案内全体。登録のボタンの下、中央寄せ）
 *   ・register-login__link（リンク。モックでは、緑の小さい文字。登録のボタンより目立たないようにする。
 *     指で押しやすい高さを取る）
 */
?>
<p class="register-login">
    <a class="register-login__link" href="<?= $this->Url->build($loginUrl) ?>">すでにアカウントをお持ちの方はログイン</a>
</p>
