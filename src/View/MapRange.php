<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 地図検索の検索範囲（1・3・10・30km）の候補と、1 段階広い範囲の決め方、「広げる」を出す条件をまとめたもの。
 * 設計書 SCR-003 の MAP-010（検索範囲を広げる）で使う。検索範囲の選択（MAP-004）でも使える。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * 地図検索の検索範囲。
 *
 * D チームは、URL の range を確かめるときに VALUES を使える（MAP-004「不正値」：候補にない値は DEFAULT に戻す）。
 * 候補と初期値は、対象地域が決まったら見直す（SCR-003 No.5）。
 */
final class MapRange
{
    /**
     * 検索範囲（km）の候補。小さい順。
     */
    public const VALUES = [1, 3, 10, 30];

    /**
     * 検索範囲（km）の初期値。
     */
    public const DEFAULT = 10;

    /**
     * 施設が「少ない」とみなす件数（仮）。これ以下なら、広げる操作を出す（MAP-010「表示条件」）。
     */
    public const FEW = 3;

    /**
     * 1 段階広い検索範囲。
     *
     * @param int $range 今の検索範囲（km）
     * @return int|null それ以上広げられないときは null
     */
    public static function next(int $range): ?int
    {
        foreach (self::VALUES as $value) {
            if ($value > $range) {
                return $value;
            }
        }

        return null;
    }

    /**
     * 「検索範囲を広げる」を出すかどうか。
     *
     * 今の範囲の施設が少ないか、次の範囲に候補があるときに出す。最大の範囲では出さない（MAP-010）。
     *
     * @param int $range 今の検索範囲（km）
     * @param int $total 今の範囲の総件数
     * @param int|null $nextCount 1 段階広げると増える件数。分からないときは null
     * @return bool 出すなら true
     */
    public static function canWiden(int $range, int $total, ?int $nextCount): bool
    {
        return self::next($range) !== null && ($total <= self::FEW || ($nextCount ?? 0) > 0);
    }
}
