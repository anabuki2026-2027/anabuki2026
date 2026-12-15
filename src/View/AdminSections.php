<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 運営管理画面の管理メニューの項目（ホーム、施設、会員・有識者、口コミ・通報、お知らせ）の種類・名前・順番と、
 * 各項目の URL、表示中の画面がどの項目にあたるかの決め方を 1 か所にまとめたもの。設計書 SCR-018 の ADM-002 にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * 運営管理画面の管理メニューの項目。
 *
 * 使う場所：
 * - 画面（C チーム）：templates/element/admin_menu.php が、名前・順番・URL・選ばれている項目に使う。
 * - Controller（D チーム）：管理者の権限で使える項目を画面に渡すときに、下の定数を使う（ADM-002 の D の担当）。
 *   例：$this->set('adminSections', [AdminSections::FACILITIES, AdminSections::NOTICES]);
 * - テスト（G チーム）：項目の順番、選ばれている項目、権限のない項目が出ないことの確認に使う。
 *
 * URL（/admin、/admin/users など）と Controller の名前は、チーム横断 提案事項「URL の一覧」の案
 * （prefix の Admin。SCR-018〜021）。施設の一覧（/admin/facilities）は案にないので、同じ形で足した仮の URL。
 * A・D チームと決まったら、下の定数だけを書きかえる。
 */
final class AdminSections
{
    /**
     * 管理画面の URL の先頭（CakePHP の prefix）の名前。
     */
    public const PREFIX = 'Admin';

    /**
     * ホーム（管理者ダッシュボード。SCR-018）。
     */
    public const HOME = 'home';

    /**
     * 施設（施設登録・編集。SCR-017）。
     */
    public const FACILITIES = 'facilities';

    /**
     * 会員・有識者（会員管理。SCR-019）。
     */
    public const USERS = 'users';

    /**
     * 口コミ・通報（口コミ・通報管理。SCR-020）。
     */
    public const REVIEWS = 'reviews';

    /**
     * お知らせ（お知らせ管理。SCR-021）。
     */
    public const NOTICES = 'notices';

    /**
     * 項目の名前。並びが、管理メニューの順番になる（ADM-002「メニュー」の順）。
     * 名前は設計書のとおり。モック 29-admin-home.png の「店舗」「利用者・有識者」「評価・通報」とは違うが、設計書を優先する。
     */
    public const LABELS = [
        self::HOME => 'ホーム',
        self::FACILITIES => '施設',
        self::USERS => '会員・有識者',
        self::REVIEWS => '口コミ・通報',
        self::NOTICES => 'お知らせ',
    ];

    /**
     * 各項目の URL（サイトの中のパス）。
     */
    public const PATHS = [
        self::HOME => '/admin',
        self::FACILITIES => '/admin/facilities',
        self::USERS => '/admin/users',
        self::REVIEWS => '/admin/reviews',
        self::NOTICES => '/admin/notices',
    ];

    /**
     * 各項目の画面を受け持つ Controller の名前（prefix の Admin の中）。
     * 表示中の画面がどの項目にあたるかを決めるのに使う（fromController()）。
     * 同じ Controller の追加・編集の画面（例：/admin/notices/add）も、同じ項目にする。
     */
    public const CONTROLLERS = [
        self::HOME => 'Dashboard',
        self::FACILITIES => 'Facilities',
        self::USERS => 'Users',
        self::REVIEWS => 'Reviews',
        self::NOTICES => 'Notices',
    ];

    /**
     * 正しい項目の値かどうか。
     *
     * @param mixed $value 調べる値
     * @return bool LABELS にある値なら true
     */
    public static function isValid(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::LABELS);
    }

    /**
     * 項目の URL（サイトの中のパス。例：/admin/users）。
     *
     * @param string $section 項目の値（LABELS のキーのどれか）
     * @return string 項目の URL
     */
    public static function url(string $section): string
    {
        return self::PATHS[$section] ?? self::PATHS[self::HOME];
    }

    /**
     * 表示中の画面の prefix と Controller の名前から、選ばれている項目を決める（ADM-002「選択状態」）。
     * 管理画面でないとき（prefix が Admin でない）と、どの項目にもあたらないときは null にする。
     *
     * @param mixed $prefix リクエストの prefix（例：Admin）
     * @param mixed $controller リクエストの controller（例：Users）
     * @return string|null 項目の値（LABELS のキーのどれか）か null
     */
    public static function fromController(mixed $prefix, mixed $controller): ?string
    {
        if ($prefix !== self::PREFIX || !is_string($controller)) {
            return null;
        }
        $section = array_search($controller, self::CONTROLLERS, true);

        return is_string($section) ? $section : null;
    }
}
