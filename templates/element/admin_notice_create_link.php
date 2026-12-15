<?php
/*
 * 【このファイルは？】
 * 管理者ダッシュボードの上部に置く「お知らせを作成」のリンク。お知らせ管理の新規作成へ移動する。
 * お知らせの作成権限がある管理者にだけ表示する。設計書 SCR-018 の ADM-011（お知らせ作成ショートカット）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\AdminSections;

/**
 * @var \App\View\AppView $this
 * @var bool|null $canCreate お知らせの作成権限があるか。D チームが管理者の権限から決めて渡す。
 *   true のときだけリンクを出す。省略したときと false のときは、何も出さない
 */

/*
 * 使い方（管理者ダッシュボード。SCR-018。templates/Admin/Dashboard/index.php の予定）：
 * ホーム上部（ADM-011「配置場所」。モック 29-admin-home.png の右上の「＋ お知らせを作成」）に置く。
 *
 *    <?= $this->element('admin_notice_create_link', [
 *        'canCreate' => $canCreateNotice ?? false,   // D チームが権限から決めて渡す（ADM-011 の D の担当）
 *    ]) ?>
 *
 * 【決まり】
 * ・作成権限がない管理者には、リンクを出さない（ADM-011「権限条件」「完成条件：権限のない管理者へ操作を表示しない」）。
 *   渡し忘れたときに、権限のない管理者へ出てしまわないよう、省略したときも出さない。
 * ・リンクを出さないのは見た目だけなので、URL を直接開かれたときの権限の確認は、D チームが移動先で必ず行う。
 * ・普通のリンクで、お知らせ管理の新規作成（/admin/notices/add。案）を開く。JavaScript がなくても移動できる。
 *   URL は、お知らせ管理の URL（AdminSections。チーム横断 提案事項の案）に、新規作成の add（Admin/Notices::add）を付けた案。
 *   作成フォームを別画面にするかモーダルにするかは SCR-021 で未決定（「画面形態」）。モーダルにする場合も、
 *   この URL で作成フォームを開いた状態にしてもらえば、このリンクは変えなくてよい。
 *   D チームと決まったら、下の $createUrl だけを書きかえる。
 */

if (!isset($canCreate) || $canCreate !== true) {
    return;
}

// お知らせ管理の新規作成（SCR-021 NOT-004）の URL（案）。
$createUrl = AdminSections::url(AdminSections::NOTICES) . '/add';

/*
 * E チームにお願いすること（見た目。モック 29-admin-home.png の右上の緑のボタン）：
 *   ・admin-notice-create（ボタンの形のリンク。押しやすい大きさ）
 *   ・admin-notice-create__icon（「＋」の絵。読み上げない）
 *   ・キーボードで移動したときに分かる枠（:focus-visible）
 */
?>
<a class="admin-notice-create" href="<?= $this->Url->build($createUrl) ?>">
    <span class="admin-notice-create__icon" aria-hidden="true"></span>お知らせを作成
</a>
