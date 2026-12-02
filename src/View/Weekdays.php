<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 曜日（月～日）の値・名前・順番を 1 か所にまとめたもの。定休日の入力（SCR-016 の SHOP-008）や、
 * 施設の営業時間・定休日の表示で使う。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * 曜日。
 *
 * 使う場所：
 * - 画面（C チーム）：templates/element/facility_hours_inputs.php の定休日の選択肢に使う。
 * - Model（B チーム）：定休日の入力チェックで、正しい曜日の値かを確かめるときに isValid() を使える。
 *
 * 値（mon～sun）は仮。B・F チームと保存の形が決まったら、下の定数だけを書きかえる。
 */
final class Weekdays
{
    /**
     * 曜日の名前。並びが、画面の順番になる（月曜日から。モック 23-shop-info.png の定休日の並び）。
     */
    public const LABELS = [
        'mon' => '月',
        'tue' => '火',
        'wed' => '水',
        'thu' => '木',
        'fri' => '金',
        'sat' => '土',
        'sun' => '日',
    ];

    /**
     * 正しい曜日の値かどうか。
     *
     * @param mixed $value 調べる値
     * @return bool LABELS にある値なら true
     */
    public static function isValid(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::LABELS);
    }
}
