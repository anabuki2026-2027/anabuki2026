<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 施設管理画面の管理メニューの項目（ダッシュボード、施設情報・営業時間など）の種類・名前・順番と、
 * 選ぶ項目の決め方、各項目の URL の作り方を 1 か所にまとめたもの。設計書 SCR-016 の SHOP-006 にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * 施設管理画面の管理メニューの項目。
 *
 * 使う場所：
 * - 画面（C チーム）：templates/element/shop_menu.php が、名前・順番・URL・選ばれている項目に使う。
 * - Controller（D チーム）：URL の section の値から、表示する項目（$section）を決めるときに resolve() を使う。
 *   例：$section = ShopSections::resolve($this->request->getQuery('section'));
 *   決まった項目に必要なデータだけを取り出して、画面に渡す（SHOP-006 の D の担当）。
 * - テスト（G チーム）：初期表示と、正しくない値のときにダッシュボードになることの確認に使う。
 *
 * URL の形（/manage/{施設の id}?section=info）は案。施設管理の URL はチーム横断 提案事項の /manage/{施設ID}、
 * 項目は section の値で選ぶ。D チームと決まったら、下の定数と url() だけを書きかえる。
 */
final class ShopSections
{
    /**
     * 項目を指定する URL の名前（例：/manage/1?section=qr）。
     */
    public const QUERY_KEY = 'section';

    /**
     * ダッシュボード。URL に section がないときと、正しくない値のときに表示する（SHOP-006「初期表示」）。
     */
    public const DASHBOARD = 'dashboard';

    /**
     * 施設情報・営業時間（SHOP-008〜010）。
     */
    public const INFO = 'info';

    /**
     * 犬の同伴条件（SHOP-011）。
     */
    public const CONDITIONS = 'conditions';

    /**
     * 写真（SHOP-012）。
     */
    public const PHOTOS = 'photos';

    /**
     * 届いた評価（SHOP-003）。
     */
    public const REVIEWS = 'reviews';

    /**
     * 店頭用QRコード（SHOP-004）。
     */
    public const QR = 'qr';

    /**
     * 運営からのお知らせ（SHOP-005）。
     */
    public const NOTICES = 'notices';

    /**
     * 項目の名前。並びが、管理メニューの順番になる（SHOP-006「メニュー」の順）。
     * 名前は各機能の設計書の「配置場所」の名前にそろえる（例：QR コードは SHOP-004 の「店頭用QRコード」メニュー）。
     */
    public const LABELS = [
        self::DASHBOARD => 'ダッシュボード',
        self::INFO => '施設情報・営業時間',
        self::CONDITIONS => '犬の同伴条件',
        self::PHOTOS => '写真',
        self::REVIEWS => '届いた評価',
        self::QR => '店頭用QRコード',
        self::NOTICES => '運営からのお知らせ',
    ];

    /**
     * 正しい項目の値かどうか。
     *
     * @param mixed $value 調べる値（URL の section の値など）
     * @return bool LABELS にある値なら true
     */
    public static function isValid(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::LABELS);
    }

    /**
     * 表示する項目を決める（SHOP-006「初期表示」）。
     * URL で正しい項目が指定されていればその項目、それ以外（指定なし・正しくない値）はダッシュボードにする。
     *
     * @param mixed $requested URL の section の値
     * @return string 項目の値（LABELS のキーのどれか）
     */
    public static function resolve(mixed $requested): string
    {
        return self::isValid($requested) ? (string)$requested : self::DASHBOARD;
    }

    /**
     * 項目の URL（サイトの中のパス。例：/manage/1?section=qr）。
     * 施設の id を必ず URL に入れるので、読み込み直しても、対象の施設と項目がそのまま残る（SHOP-006「条件保持」）。
     * ダッシュボードは section を付けない（/manage/1）。
     *
     * @param string $facilityId 施設の id（1 以上の整数の文字。呼び出す側で確かめておく）
     * @param string $section 項目の値（LABELS のキーのどれか）
     * @return string 項目の URL
     */
    public static function url(string $facilityId, string $section): string
    {
        $path = '/manage/' . rawurlencode($facilityId);
        if ($section === self::DASHBOARD) {
            return $path;
        }

        return $path . '?' . http_build_query([self::QUERY_KEY => $section]);
    }
}
