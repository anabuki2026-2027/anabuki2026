<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * お知らせの掲載先（利用者サイト・施設管理画面・両方）の値・名前・順番と、どこに表示されるかの説明を 1 か所にまとめたもの。
 * 設計書 SCR-021 の NOT-004（お知らせ新規作成フォーム）と NOT-006（掲載先選択）で使う。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * お知らせの掲載先。
 *
 * 使う場所：
 * - 画面（C チーム）：templates/element/admin_notice_form.php の「掲載先」の選択肢と説明に使う。
 * - Model（B チーム）：入力チェックで、定義済みの掲載先の値かを確かめるときに isValid() を使える
 *   （NOT-006 の B の担当：掲載先の許可値と検証条件を定義する）。
 *
 * 選択肢と名前は設計書 NOT-006 のとおり（利用者サイト、施設管理画面、両方）。
 * モック 36-notice-create-popup.png の「利用者サイト」「店舗管理」「すべて」とは名前が違うが、設計書を優先する。
 * 値（site など）は仮。B・F チームと決まったら、下の定数を書きかえる。
 */
final class NoticeTargets
{
    /**
     * 利用者サイト。トップページ（SCR-001）のお知らせ領域に表示する。
     */
    public const SITE = 'site';

    /**
     * 施設管理画面。施設情報管理画面（SCR-016）の運営からのお知らせ領域に表示する。
     */
    public const SHOP = 'shop';

    /**
     * 両方。利用者サイトと施設管理画面の両方に表示する。
     */
    public const BOTH = 'both';

    /**
     * 掲載先の名前。並びが、選択肢の順番になる（NOT-006「選択肢」の順）。
     */
    public const LABELS = [
        self::SITE => '利用者サイト',
        self::SHOP => '施設管理画面',
        self::BOTH => '両方',
    ];

    /**
     * どこに表示されるかの説明。選ぶときの説明に使う。
     */
    public const DESCRIPTIONS = [
        self::SITE => 'トップページのお知らせに表示されます。',
        self::SHOP => '施設管理画面の「運営からのお知らせ」に表示されます。施設の管理者だけが見られます。',
        self::BOTH => 'トップページと施設管理画面の両方に表示されます。',
    ];

    /**
     * 正しい掲載先の値かどうか。
     *
     * @param mixed $value 調べる値
     * @return bool LABELS にある値なら true
     */
    public static function isValid(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::LABELS);
    }
}
