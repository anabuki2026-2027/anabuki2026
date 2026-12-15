<?php
/*
 * 【このファイルは？】
 * 運営管理画面の共通の管理メニュー（ホーム、施設、会員・有識者、口コミ・通報、お知らせ）。
 * 表示中の画面の項目を示し、権限のある管理画面へのリンクを並べる。設計書 SCR-018 の ADM-002（管理メニュー・画面遷移）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\AdminSections;

/**
 * @var \App\View\AppView $this
 * @var string|null $current 選んでいる項目。AdminSections の値（home、users など）。
 *   省略すると、表示中の画面の prefix と Controller から決める（例：/admin/notices/add ならお知らせ）。
 *   どの項目にもあたらないときは、どの項目も選ばない
 * @var array<int, string>|null $allowed 管理者の権限で使える項目（AdminSections の値の一覧）。
 *   D チームが管理者の権限から決めて渡す。ここにない項目は、メニューに出さない。ホームはいつも出す。
 *   省略すると、すべての項目を出す（運営管理者はすべての管理操作ができる。チーム横断 提案事項「管理者」の案）
 */

/*
 * 使い方（運営管理画面のファイル。SCR-017〜021。templates/Admin/ の各画面、または管理画面のレイアウト）：
 *
 *    <?= $this->element('admin_menu', [
 *        'allowed' => $adminSections ?? null,   // D チームが権限から決めて渡す（ADM-002 の D の担当）
 *    ]) ?>
 *
 *    選んでいる項目を指定したいとき（Controller の名前が AdminSections::CONTROLLERS と違うときなど）：
 *
 *    <?= $this->element('admin_menu', ['current' => AdminSections::NOTICES]) ?>
 *
 * 【画面の移動】
 * ・各項目は普通のリンクで、押すとその管理画面（/admin、/admin/users など。AdminSections::url() で作る）を開く。
 *   JavaScript がなくても移動できる（ADM-002「動作内容」）。
 * ・選んでいる項目には aria-current="page" を付ける。読み上げソフトでも現在位置が分かる（ADM-002「選択状態」
 *   「アクセシビリティ」）。リンクなので、Tab キーで移動し、Enter キーで選べる。
 * ・権限のない項目は出さない（ADM-002「権限別表示」）。メニューに出さないのは見た目だけなので、
 *   URL を直接開かれたときの確認は、D チームが各管理画面で必ず行う（ADM-001）。
 */

$hasCurrent = isset($current);
if ($hasCurrent && !AdminSections::isValid($current)) {
    throw new InvalidArgumentException(
        '管理メニューの current には、AdminSections の値（home、users など）を指定してください。',
    );
}
$currentValue = $hasCurrent
    ? (string)$current
    : AdminSections::fromController(
        $this->getRequest()->getParam('prefix'),
        $this->getRequest()->getParam('controller'),
    );

$visibleSections = array_keys(AdminSections::LABELS);
if (isset($allowed)) {
    if (!is_array($allowed)) {
        throw new InvalidArgumentException('管理メニューの allowed には、AdminSections の値の一覧（配列）を指定してください。');
    }
    foreach ($allowed as $allowedValue) {
        if (!AdminSections::isValid($allowedValue)) {
            $allowedText = is_scalar($allowedValue) ? (string)$allowedValue : gettype($allowedValue);
            throw new InvalidArgumentException("管理メニューの allowed の「{$allowedText}」は、AdminSections の値にしてください。");
        }
    }
    // ホームは、どの管理者も最初に開く画面なので、いつも出す。並びは AdminSections::LABELS の順のまま。
    $visibleSections = array_values(array_filter(
        $visibleSections,
        fn(string $section): bool => $section === AdminSections::HOME || in_array($section, $allowed, true),
    ));
}
// 権限のない項目を表示中のとき（D チームが画面を止めるはずだが、念のため）は、どの項目も選ばない。
if ($currentValue !== null && !in_array($currentValue, $visibleSections, true)) {
    $currentValue = null;
}
$currentLabel = $currentValue !== null ? AdminSections::LABELS[$currentValue] : null;

/*
 * 【E チームへ：狭い画面での開け閉め（動き）。C チーム決定事項 3「管理画面」】
 * - 960px 未満では、管理メニューを開閉式にする。960px 以上では、いつも横に出す。
 *   （モック mobile/29-admin-home.png は横に並べてスクロールする形だが、決定事項 3 の開閉式を優先する）
 * - JavaScript がないときは、開け閉めのボタン（data-admin-menu-toggle）は hidden のまま、メニューの一覧はいつも出る。
 * - JavaScript では、960px 未満のときだけ、ボタンの hidden を外し、aria-expanded="false" にして、
 *   一覧（aria-controls の id。admin-menu-list）を隠す。ボタンを押したら開け閉めし、aria-expanded を合わせる。
 *   960px 以上になったら、ボタンを隠し、一覧を出す。
 * - 項目を選ぶとページが移動するので、開いたままにしておく処理はいらない。
 *   閉じていても、ボタンの文字に今の項目の名前（「管理メニュー：お知らせ」）が出るので、現在位置は分かる。
 *
 * 【E チームへ：見た目（モック 29-admin-home.png の左の列）】
 * - .admin-menu（メニュー全体の箱）、.admin-menu__toggle（開け閉めのボタン）と .admin-menu__toggle-current（今の項目の名前）。
 * - .admin-menu__link（各項目。押しやすい高さ）と、aria-current="page" の項目（モックの、左の線と薄い色の背景）。
 * - .admin-menu__icon（項目の絵。data-admin-section の値で絵を変える。読み上げない）。
 * - キーボードで移動したときに、どの項目にいるかが分かる枠（:focus-visible）を付ける。
 */
?>
<nav class="admin-menu" aria-label="管理メニュー">
    <button
        type="button"
        class="admin-menu__toggle"
        aria-controls="admin-menu-list"
        aria-expanded="true"
        data-admin-menu-toggle
        hidden
    >
        管理メニュー<?php if ($currentLabel !== null) : ?><span
            class="admin-menu__toggle-current">：<?= h($currentLabel) ?></span><?php endif; ?>
    </button>
    <ul class="admin-menu__list" id="admin-menu-list">
        <?php foreach ($visibleSections as $sectionKey) : ?>
            <li class="admin-menu__item">
                <a
                    class="admin-menu__link"
                    href="<?= $this->Url->build(AdminSections::url($sectionKey)) ?>"
                    data-admin-section="<?= h($sectionKey) ?>"
                    <?= $sectionKey === $currentValue ? 'aria-current="page"' : '' ?>
                >
                    <span class="admin-menu__icon" aria-hidden="true"></span>
                    <span class="admin-menu__label"><?= h(AdminSections::LABELS[$sectionKey]) ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
