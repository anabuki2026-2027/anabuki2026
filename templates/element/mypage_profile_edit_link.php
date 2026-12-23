<?php
/*
 * 【このファイルは？】
 * マイページの会員情報の領域に出す、会員情報変更画面へのリンク（「会員情報を変更」）と、変更できる内容の説明。
 * ログインしているときだけ出す。設計書 SCR-010 の MEM-007（会員情報変更画面への導線）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 */

/*
 * 使い方（マイページの画面のファイル。SCR-010。会員情報の領域（MEM-004）の中、ニックネームなどの表示の下に置く）：
 *
 *    <?= $this->element('mypage_profile_edit_link') ?>
 *
 * ・画面のファイルの場所は仮（mypage_guide.php と同じ。D チームと合意前）。
 * ・説明の文に id（mypage-profile-edit-description）を付けているので、1 つの画面に 1 つだけ置く。
 *
 * 【リンク先】
 * ・会員情報変更の画面（SCR-022 を新設する案。チーム横断 X-21、D・A と合意前）の URL は仮
 *   （チーム横断 提案事項の /member/edit）。決まったら $editUrl を合わせる。
 * ・本人かどうかと、変更してよいかどうかの確認は、リンク先の画面で D チームが行う（MEM-007「連携」）。
 *   この部品は、会員 ID などをリンクに付けない（ログインしている本人の情報だけを変更する画面なので）。
 *
 * 【表示の条件】
 * ・ログインしているときだけ出す。ログインしていないときは何も出さない。
 *   ログインしているかどうかは、header.php と同じく、ログインの仕組みが入れる identity だけで判断する（COM-005）。
 *
 * 【文】
 * ・リンクの文は、設計書 MEM-007「操作方法」の「会員情報を変更」をそのまま使った。
 * ・変更できる内容は、設計書 MEM-007「動作内容」（ニックネームなど）と、チーム横断 提案事項（ニックネーム、会員区分、
 *   プロフィール画像）のうち、ニックネームとプロフィール画像だけを書き、「など」を付けた。
 *   会員区分を変更できるかは決まっていない（teamC_未決定事項。A・D）ので、書いていない。決まったら足す。
 * ・メールアドレスと専門家の資格は、この操作では変更しない（MEM-007「対象外」）ので、そのことを書いた。
 *   退会は初期公開の対象外（SCR-010 No.15）なので、書いていない。
 * ・パスワードの変更は、別のリンク（MEM-008）で案内する。
 * ・モック 16-member-owner.png の会員情報の枠には、このリンクがない（ログアウトのボタンだけ）。
 */

// ログインしていないときは何も出さない（ログインの仕組みが入れる identity で判断する。header.php と同じ）。
if ($this->getRequest()->getAttribute('identity') === null) {
    return;
}

// 会員情報変更の画面の URL（仮。SCR-022 の案、チーム横断 提案事項の /member/edit）
$editUrl = '/member/edit';

/*
 * E チームにお願いすること（見た目。モックにはないので、会員情報の枠の「ログアウト」のボタンの近くを想定）：
 *   ・mypage-profile-edit（リンクと説明のまとまり）
 *   ・mypage-profile-edit__link（リンク。ボタンのような見た目でよいが、ログアウトのボタンと見分けが付くようにする。
 *     指で押しやすい高さを取る）
 *   ・mypage-profile-edit__description（変更できる内容の説明。リンクより目立たなくてよい）
 */
?>
<div class="mypage-profile-edit">
    <a
        class="mypage-profile-edit__link"
        href="<?= $this->Url->build($editUrl) ?>"
        aria-describedby="mypage-profile-edit-description"
    >会員情報を変更</a>
    <p class="mypage-profile-edit__description" id="mypage-profile-edit-description">
        ニックネームやプロフィール画像などを変更できます。メールアドレスと専門家の資格は、ここでは変更できません。
    </p>
</div>
