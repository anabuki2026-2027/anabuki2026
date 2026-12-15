<?php
/*
 * 【このファイルは？】
 * 運営管理画面の管理メニューの下に置く、「利用者サイトを確認する」「施設管理画面を確認する（閲覧のみ）」のリンク。
 * どちらも新しい画面で開き、運営管理者のまま表示を確かめる。設計書 SCR-018 の ADM-012（利用者サイト・施設管理画面の確認）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\ShopSections;

/**
 * @var \App\View\AppView $this
 * @var int|string|null $facilityId 施設管理画面で開く施設の id（1 以上の整数）。
 *   施設が決まっている画面（施設登録・編集の画面など）で渡す。省略すると、施設を選ぶところから開く
 */

/*
 * 使い方（運営管理画面のファイル。SCR-017〜021。管理メニュー（admin_menu.php）のすぐ下に置く）：
 *
 *    <?= $this->element('admin_menu', ['allowed' => $adminSections ?? null]) ?>
 *    <?= $this->element('admin_site_links') ?>
 *
 *    施設が決まっている画面（例：施設の編集画面。SCR-017）：
 *    <?= $this->element('admin_site_links', ['facilityId' => $facility->id]) ?>
 *
 * 【決まり】
 * ・どちらも普通のリンクで、新しい画面（タブ）で開く（ADM-012「動作内容：対象画面を別タブ等で表示」）。
 *   rel="noopener" を付け、開いた画面から管理画面を操作できないようにする。
 * ・利用者サイトは、トップページ（/）を開く。利用者向けの公開状態を確かめるため（ADM-012「完成条件」）。
 * ・施設管理画面は、運営管理者のまま「閲覧のみ」で開く（ADM-012「施設管理画面」「セキュリティ」）。
 *   施設管理者に切り替える操作（代理ログインなど）は置かない。リンクで送るのは施設の id だけで、
 *   権限や役割を変える値は送らない。なりすまし操作を起こさないため（ADM-012「完成条件」）。
 * ・URL は施設管理の URL（ShopSections。チーム横断 提案事項の /manage/{施設ID}）。施設の id がないときは /manage（案）。
 *   運営管理者が /manage・/manage/{施設ID} を開いたときに、閲覧だけにすること（保存のボタンなどを出さず、
 *   送られても受け付けない）と、/manage で施設を選べるようにすること（SHOP-001 の施設選択を使う案）は、
 *   D チームにお願いする（ADM-012 の D の担当「管理者権限と施設管理権限を区別して遷移を制御する」）。
 *   URL が決まったら、下の $manageUrl だけを書きかえる。
 */

$facilityIdText = isset($facilityId) && (is_int($facilityId) || is_string($facilityId)) ? (string)$facilityId : '';
if ($facilityIdText !== '' && !preg_match('/\A[1-9][0-9]*\z/', $facilityIdText)) {
    throw new InvalidArgumentException('確認用のリンクの facilityId には、施設の id（1 以上の整数）を指定してください。');
}

// 施設管理画面（SCR-016）の URL（案）。施設が決まっていれば、その施設のダッシュボード。
$manageUrl = $facilityIdText !== '' ? ShopSections::url($facilityIdText, ShopSections::DASHBOARD) : '/manage';

/*
 * E チームにお願いすること（見た目。モック 29-admin-home.png の左の列の下。線で区切った小さな文字のリンク）：
 *   ・admin-site-links（全体。管理メニューとの間に区切りの線）、admin-site-links__link（各リンク）
 *   ・admin-site-links__icon（「↗」の絵。読み上げない）
 *   ・admin-site-links__new-window（「（新しい画面で開きます）」。見た目では隠し、読み上げには残す）
 *   ・admin-site-links__note（閲覧のみの説明。小さな文字）
 */
?>
<nav class="admin-site-links" aria-label="公開画面の確認">
    <ul class="admin-site-links__list">
        <li class="admin-site-links__item">
            <a
                class="admin-site-links__link"
                href="<?= $this->Url->build('/') ?>"
                target="_blank"
                rel="noopener"
                data-admin-site-link="public"
            >
                利用者サイトを確認する<span class="admin-site-links__new-window">（新しい画面で開きます）</span>
                <span class="admin-site-links__icon" aria-hidden="true"></span>
            </a>
        </li>
        <li class="admin-site-links__item">
            <a
                class="admin-site-links__link"
                href="<?= $this->Url->build($manageUrl) ?>"
                target="_blank"
                rel="noopener"
                data-admin-site-link="manage"
            >
                施設管理画面を確認する（閲覧のみ）<span class="admin-site-links__new-window">（新しい画面で開きます）</span>
                <span class="admin-site-links__icon" aria-hidden="true"></span>
            </a>
            <p class="admin-site-links__note">
                運営管理者のまま表示します。施設管理者として操作することはできません。
            </p>
        </li>
    </ul>
</nav>
