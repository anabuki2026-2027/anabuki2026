<?php
/*
 * 【このファイルは？】
 * 施設管理画面の管理メニュー（ダッシュボード、施設情報・営業時間、犬の同伴条件、写真、届いた評価、
 * 店頭用QRコード、運営からのお知らせ）。選んでいる項目を示し、各項目の画面へのリンクを並べる。
 * 設計書 SCR-016 の SHOP-006（管理メニュー・画面切り替え）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\ShopSections;

/**
 * @var \App\View\AppView $this
 * @var int|string $facilityId 対象の施設の id（1 以上の整数。必須）。各項目の URL に入れる
 * @var string $current 選んでいる項目（必須）。ShopSections の値（dashboard、info など）。
 *   D チームが ShopSections::resolve() で URL の section から決めたものを渡す
 * @var array<string, int>|null $counts 項目の横に出す件数（例：['reviews' => 6, 'notices' => 2]）。
 *   キーは ShopSections の値。0 と、渡さない項目には出さない。省略すると、どの項目にも出さない
 */

/*
 * 使い方（施設管理画面のファイル。SCR-016。templates/Manage/Facilities/view.php の予定）：
 *
 *    <?= $this->element('shop_menu', [
 *        'facilityId' => $facility->id,
 *        'current' => $section,                       // D チームが ShopSections::resolve() で決める
 *        'counts' => [
 *            ShopSections::REVIEWS => $reviewCount,   // 公開中の評価の件数（モック 22-shop-dashboard.png の「6」）
 *            ShopSections::NOTICES => $noticeCount,   // 掲載中のお知らせの件数（同じく「2」）
 *        ],
 *    ]) ?>
 *
 * 【画面の切り替え】
 * ・各項目は普通のリンクで、押すと /manage/{施設の id}?section=〇〇 を開き直す（URL は ShopSections::url() で作る）。
 *   施設と項目が URL に入るので、読み込み直しても、ブックマークから開いても、同じ施設・同じ項目になる
 *   （SHOP-006「条件保持」）。JavaScript がなくても切り替えられる。
 * ・選んでいる項目には aria-current="page" を付ける。読み上げソフトでも現在位置が分かる（SHOP-006「アクセシビリティ」）。
 *   リンクなので、Tab キーで移動し、Enter キーで選べる。
 * ・担当外の施設や正しくない項目の扱いは D チーム（SHOP-001、SHOP-006 の D の担当）。正しくない section は、
 *   ShopSections::resolve() でダッシュボードになる。
 */

$facilityIdText = isset($facilityId) && (is_int($facilityId) || is_string($facilityId)) ? (string)$facilityId : '';
if (!preg_match('/\A[1-9][0-9]*\z/', $facilityIdText)) {
    throw new InvalidArgumentException('管理メニューの facilityId には、施設の id（1 以上の整数）を指定してください。');
}
$currentValue = $current ?? '';
if (!ShopSections::isValid($currentValue)) {
    throw new InvalidArgumentException(
        '管理メニューの current には、ShopSections の値（dashboard、info など）を指定してください。',
    );
}
$countList = [];
if (isset($counts) && is_array($counts)) {
    foreach ($counts as $countKey => $countValue) {
        if (!ShopSections::isValid($countKey)) {
            throw new InvalidArgumentException("管理メニューの counts のキー「{$countKey}」は、ShopSections の値にしてください。");
        }
        if (!is_int($countValue) || $countValue < 0) {
            throw new InvalidArgumentException("管理メニューの counts の「{$countKey}」には、0 以上の整数を指定してください。");
        }
        $countList[$countKey] = $countValue;
    }
}
$currentLabel = ShopSections::LABELS[$currentValue];

/*
 * 【E チームへ：狭い画面での開け閉め（動き）。C チーム決定事項 3「管理画面」】
 * - 960px 未満では、管理メニューを開閉式にする。960px 以上では、いつも横に出す。
 * - JavaScript がないときは、開け閉めのボタン（data-shop-menu-toggle）は hidden のまま、メニューの一覧はいつも出る。
 * - JavaScript では、960px 未満のときだけ、ボタンの hidden を外し、aria-expanded="false" にして、
 *   一覧（aria-controls の id。shop-menu-list）を隠す。ボタンを押したら開け閉めし、aria-expanded を合わせる。
 *   960px 以上になったら、ボタンを隠し、一覧を出す。
 * - 項目を選ぶとページを読み込み直すので、開いたままにしておく処理はいらない（読み込み直したら閉じた状態でよい）。
 *   閉じていても、ボタンの文字に今の項目の名前（「管理メニュー：店頭用QRコード」）が出るので、現在位置は分かる。
 *
 * 【E チームへ：見た目（モック 22-shop-dashboard.png の左の列）】
 * - .shop-menu（メニュー全体の箱）、.shop-menu__toggle（開け閉めのボタン）と .shop-menu__toggle-current（今の項目の名前）。
 * - .shop-menu__link（各項目。押しやすい高さ）と、aria-current="page" の項目（モックの、左の線と薄い色の背景）。
 * - .shop-menu__icon（項目の絵。data-shop-section の値で絵を変える。読み上げない）、.shop-menu__arrow（右の「>」）。
 * - .shop-menu__count（件数の丸）。.shop-menu__count-unit（「件」）は、見た目では隠し、読み上げには残す。
 * - キーボードで移動したときに、どの項目にいるかが分かる枠（:focus-visible）を付ける。
 */
?>
<nav class="shop-menu" aria-label="施設管理メニュー">
    <button
        type="button"
        class="shop-menu__toggle"
        aria-controls="shop-menu-list"
        aria-expanded="true"
        data-shop-menu-toggle
        hidden
    >
        管理メニュー<span class="shop-menu__toggle-current">：<?= h($currentLabel) ?></span>
    </button>
    <ul class="shop-menu__list" id="shop-menu-list">
        <?php foreach (ShopSections::LABELS as $sectionKey => $sectionLabel) : ?>
            <li class="shop-menu__item">
                <a
                    class="shop-menu__link"
                    href="<?= $this->Url->build(ShopSections::url($facilityIdText, $sectionKey)) ?>"
                    data-shop-section="<?= h($sectionKey) ?>"
                    <?= $sectionKey === $currentValue ? 'aria-current="page"' : '' ?>
                >
                    <span class="shop-menu__icon" aria-hidden="true"></span>
                    <span class="shop-menu__label"><?= h($sectionLabel) ?></span>
                    <?php if (($countList[$sectionKey] ?? 0) > 0) : ?>
                        <span class="shop-menu__count">
                            <?= h((string)$countList[$sectionKey]) ?><span class="shop-menu__count-unit">件</span>
                        </span>
                    <?php else : ?>
                        <span class="shop-menu__arrow" aria-hidden="true"></span>
                    <?php endif; ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
