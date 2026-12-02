<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 施設のバリアフリー情報の項目（車いす対応トイレ、エレベーター、補助犬向け案内）と、状態（あり・なし・未確認）、
 * 確認情報（最終確認日・確認者の区分）の値・名前・順番を 1 か所にまとめたもの。
 * 設計書 SCR-016 の SHOP-009（連絡先・アクセス・バリアフリー入力）と、SCR-017 の FAC-005（バリアフリー情報入力）で使う。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

use DateTimeImmutable;

/**
 * バリアフリー情報。
 *
 * 使う場所：
 * - 画面（C チーム）：templates/element/facility_contact_inputs.php の選択肢に使う。施設詳細のバリアフリーの表示でも使える。
 * - Model（B チーム）：入力チェックで、正しい状態の値かを確かめるときに isValidStatus() を使える
 *   （SHOP-009 の B の担当：設備状態の許可値を検証する）。確認者の区分は isValidChecker() を使える（FAC-005）。
 *
 * 項目の値（toilet など）は、チーム横断 提案事項の検索の条件（access[] の値）にそろえた案。
 * 入力欄の名前（barrier_free_toilet など）と状態の値（yes・no・unknown）も仮。
 * B・F チームと決まったら、下の定数だけを書きかえる。
 */
final class BarrierFree
{
    /**
     * 項目の名前。並びが、画面の順番になる（SHOP-009「バリアフリー」の順）。
     */
    public const ITEMS = [
        'toilet' => '車いす対応トイレ',
        'elevator' => 'エレベーター',
        'assistance_dog' => '補助犬向け案内',
    ];

    /**
     * あり。
     */
    public const YES = 'yes';

    /**
     * なし。
     */
    public const NO = 'no';

    /**
     * 未確認。値がないとき（まだ入力していないとき）もこれにする（チーム横断 提案事項「未入力の扱い」の案）。
     */
    public const UNKNOWN = 'unknown';

    /**
     * 状態の名前。並びが、選択肢の順番になる（SHOP-009「あり・なし・未確認」の順）。
     */
    public const STATUSES = [
        self::YES => 'あり',
        self::NO => 'なし',
        self::UNKNOWN => '未確認',
    ];

    /**
     * 最終確認日の入力欄の名前（仮）。FAC-005「確認情報：必要に応じて確認日と確認者を記録する」。
     */
    public const CHECKED_ON_FIELD = 'barrier_free_checked_on';

    /**
     * 確認者の区分の入力欄の名前（仮）。
     */
    public const CHECKED_BY_FIELD = 'barrier_free_checked_by';

    /**
     * 確認者の区分：施設（施設管理者が確かめた）。
     */
    public const CHECKED_BY_FACILITY = 'facility';

    /**
     * 確認者の区分：運営（運営管理者が確かめた）。
     */
    public const CHECKED_BY_OPERATOR = 'operator';

    /**
     * 確認者の区分の名前。並びが、選択肢の順番になる（チーム横断 提案事項「確認の記録：確認者の区分（施設、運営）」）。
     */
    public const CHECKERS = [
        self::CHECKED_BY_FACILITY => '施設',
        self::CHECKED_BY_OPERATOR => '運営',
    ];

    /**
     * 確認し直す目安の月数。最終確認からこれを超えたら、古い情報として注意を出す
     * （チーム横断 提案事項「更新の目安は 1 年」「最終確認から 12 か月を超えたら…と表示する」）。
     */
    public const STALE_MONTHS = 12;

    /**
     * 入力欄の名前（仮。例：barrier_free_toilet）。
     *
     * @param string $item 項目の値（ITEMS のキーのどれか）
     * @return string 入力欄の名前
     */
    public static function fieldName(string $item): string
    {
        return 'barrier_free_' . $item;
    }

    /**
     * 正しい状態の値かどうか。
     *
     * @param mixed $value 調べる値
     * @return bool STATUSES にある値なら true
     */
    public static function isValidStatus(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::STATUSES);
    }

    /**
     * 正しい確認者の区分の値かどうか。
     *
     * @param mixed $value 調べる値
     * @return bool CHECKERS にある値なら true
     */
    public static function isValidChecker(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::CHECKERS);
    }

    /**
     * 最終確認日から STALE_MONTHS か月を超えているかどうか（古い情報の注意を出すかどうか）。
     * 施設詳細の注意（SCR-004 No.8 の案）でも、同じ決まりで使える。
     *
     * @param string $checkedOn 最終確認日（「2025-10-01」の形）
     * @param string $today 今日の日付（「2026-12-01」の形。日本時間の日付を渡す）
     * @return bool 超えていれば true。日付の形でないときは false
     */
    public static function isStale(string $checkedOn, string $today): bool
    {
        $checked = DateTimeImmutable::createFromFormat('!Y-m-d', $checkedOn);
        $now = DateTimeImmutable::createFromFormat('!Y-m-d', $today);
        if ($checked === false || $now === false) {
            return false;
        }

        return $checked->modify('+' . self::STALE_MONTHS . ' months') < $now;
    }
}
