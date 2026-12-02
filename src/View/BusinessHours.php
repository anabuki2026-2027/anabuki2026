<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 施設の営業時間の状態（確認済み・未確認）と、定休日の種類（定休日あり・年中無休）の値・名前・順番を
 * 1 か所にまとめたもの。設計書 SCR-017 の FAC-003（営業時間・定休日入力）で使う。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * 営業時間の状態と定休日の種類。
 *
 * 使う場所：
 * - 画面（C チーム）：templates/element/facility_hours_inputs.php の、運営管理者の画面（admin）の選択肢に使う。
 * - Model（B チーム）：入力チェックで、正しい値かを確かめるときに isValidStatus()・isValidClosedType() を使える
 *   （FAC-003 の B の担当：時刻、曜日、各状態の組合せを検証する）。
 *
 * 「未確認」と「年中無休」を別の値で持つのは、FAC-003「未確認：営業時間が未確認である状態と、年中無休を区別する」のため。
 * 定休日を 1 つも選ばないだけでは、年中無休なのか、まだ確かめていないのかが分からない。
 * 入力欄の名前（hours_status・closed_day_type）と値（confirmed など）は仮。
 * B・F チームと決まったら、下の定数だけを書きかえる。
 */
final class BusinessHours
{
    /**
     * 営業時間の状態の入力欄の名前（仮）。
     */
    public const STATUS_FIELD = 'hours_status';

    /**
     * 定休日の種類の入力欄の名前（仮）。
     */
    public const CLOSED_TYPE_FIELD = 'closed_day_type';

    /**
     * 確認済み。開店時刻・閉店時刻と、定休日の種類が必要になる。
     */
    public const CONFIRMED = 'confirmed';

    /**
     * 未確認。値がないとき（まだ入力していないとき）もこれにする（チーム横断 提案事項「未入力の扱い」と同じ考え方）。
     */
    public const UNKNOWN = 'unknown';

    /**
     * 営業時間の状態の名前。並びが、選択肢の順番になる。
     */
    public const STATUSES = [
        self::CONFIRMED => '確認済み',
        self::UNKNOWN => '未確認',
    ];

    /**
     * 営業時間の状態ごとの、利用者からの見え方（チーム横断 提案事項「営業時間」の案）。選ぶときの説明に使う。
     */
    public const STATUS_DESCRIPTIONS = [
        self::CONFIRMED => '下の営業時間と定休日を、施設の詳細画面に表示します。',
        self::UNKNOWN => '営業時間は表示せず、「営業時間を確認してください」と表示します。「営業中」の検索にも出ません。',
    ];

    /**
     * 定休日あり。定休日の曜日を 1 つ以上選ぶ。
     */
    public const WEEKLY = 'weekly';

    /**
     * 年中無休（定休日なし）。定休日の曜日は選ばない。
     */
    public const NONE = 'none';

    /**
     * 定休日の種類の名前。並びが、選択肢の順番になる。
     */
    public const CLOSED_TYPES = [
        self::WEEKLY => '定休日あり（下で曜日を選ぶ）',
        self::NONE => '年中無休（定休日なし）',
    ];

    /**
     * 正しい営業時間の状態の値かどうか。
     *
     * @param mixed $value 調べる値
     * @return bool STATUSES にある値なら true
     */
    public static function isValidStatus(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::STATUSES);
    }

    /**
     * 正しい定休日の種類の値かどうか。
     *
     * @param mixed $value 調べる値
     * @return bool CLOSED_TYPES にある値なら true
     */
    public static function isValidClosedType(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::CLOSED_TYPES);
    }
}
