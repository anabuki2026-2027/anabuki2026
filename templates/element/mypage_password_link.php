<?php
/*
 * 【このファイルは？】
 * マイページのアカウント設定の領域に出す、パスワード変更画面へのリンク（「パスワードを変更」）と、
 * パスワードを忘れたときの再設定との違いの説明。ログインしているときだけ出す。
 * 設計書 SCR-010 の MEM-008（パスワード変更導線）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 */

/*
 * 使い方（マイページの画面のファイル。SCR-010。アカウント設定の領域（MEM-008「配置場所」）に置く）：
 *
 *    <?= $this->element('mypage_password_link') ?>
 *
 * ・画面のファイルの場所は仮（mypage_guide.php と同じ。D チームと合意前）。
 * ・アカウント設定の領域は、モック 16-member-owner.png にはない。会員情報の領域（MEM-004）の中に、
 *   会員情報変更のリンク（mypage_profile_edit_link.php、MEM-007）と並べて置くか、別の領域を作るかは、E チームと決める。
 * ・説明の文に id（mypage-password-description）を付けているので、1 つの画面に 1 つだけ置く。
 *
 * 【リンク先】
 * ・ログインしている会員用のパスワード変更の画面（SCR-023 を新設する案。チーム横断 X-21、D・A と合意前）の URL は仮
 *   （チーム横断 提案事項の /member/password）。決まったら $passwordUrl を合わせる。
 * ・ログインしていない人向けのパスワード再設定（SCR-009。/password/forgot）とは別の画面（MEM-008「区別」）。
 * ・今のパスワードの確認と、変更してよいかどうかの確認は、リンク先の画面で B・D チームが行う（MEM-008「連携」）。
 *
 * 【表示の条件】
 * ・ログインしているときだけ出す。ログインしていないときは何も出さない。
 *   ログインしているかどうかは、header.php と同じく、ログインの仕組みが入れる identity だけで判断する（COM-005）。
 *
 * 【文】
 * ・リンクの文は、設計書 MEM-008「操作方法」の「パスワードを変更」をそのまま使った。
 * ・説明の 1 文目は、MEM-008「本人確認」（今のパスワードを確認してから変更する）に合わせた。
 * ・2 文目は、MEM-008 の C の担当「再設定との違いを表示する」に合わせた。
 *   リンクの名前は、ログイン画面（login_password_input.php、LOGIN-006）の「パスワードを忘れた場合」と同じにした。
 * ・変更したあとに、ほかの端末のログインが解除されるか（チーム横断 X-21 の案）は、合意前なので書いていない。
 *   決まったら、変更の画面か、この説明に足す。
 */

// ログインしていないときは何も出さない（ログインの仕組みが入れる identity で判断する。header.php と同じ）。
if ($this->getRequest()->getAttribute('identity') === null) {
    return;
}

// パスワード変更の画面の URL（仮。SCR-023 の案、チーム横断 提案事項の /member/password）
$passwordUrl = '/member/password';

/*
 * E チームにお願いすること（見た目。モックにはない）：
 *   ・mypage-password（リンクと説明のまとまり）
 *   ・mypage-password__link（リンク。会員情報変更のリンク（mypage-profile-edit__link）と同じ見た目でよい。
 *     指で押しやすい高さを取る）
 *   ・mypage-password__description（今のパスワードが必要なことと、再設定との違いの説明。リンクより目立たなくてよい）
 */
?>
<div class="mypage-password">
    <a
        class="mypage-password__link"
        href="<?= $this->Url->build($passwordUrl) ?>"
        aria-describedby="mypage-password-description"
    >パスワードを変更</a>
    <p class="mypage-password__description" id="mypage-password-description">
        今のパスワードを確かめてから、新しいパスワードに変更します。
        今のパスワードを忘れたときは、ログイン画面の「パスワードを忘れた場合」から再設定してください。
    </p>
</div>
