<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 地図検索で、中心の座標から施設までの直線距離（km）を求める計算をまとめたもの。
 * 緯度・経度の検査は App\View\FacilityLocation を使う。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Facility;

use App\View\FacilityLocation;

/**
 * 2 点間の直線距離（Haversine 公式）。
 *
 * 地図検索の「中心から近い順」「検索範囲（1・3・10・30km）」の判定に使う。
 * 道路に沿った距離ではなく、地球の上の直線距離（C チームの MapPins の表と同じ）。
 */
final class FacilityDistance
{
    /**
     * 地球の平均半径（km）。
     */
    public const EARTH_RADIUS_KM = 6371.0;

    /**
     * 中心から施設までの直線距離（km）を求める。
     *
     * @param mixed $fromLat 中心の緯度
     * @param mixed $fromLng 中心の経度
     * @param mixed $toLat 施設の緯度
     * @param mixed $toLng 施設の経度
     * @return float|null 距離（km、小数 3 けた）。座標が無効なら null
     */
    public static function kilometers(
        mixed $fromLat,
        mixed $fromLng,
        mixed $toLat,
        mixed $toLng,
    ): ?float {
        $lat1 = FacilityLocation::toNumber($fromLat);
        $lng1 = FacilityLocation::toNumber($fromLng);
        $lat2 = FacilityLocation::toNumber($toLat);
        $lng2 = FacilityLocation::toNumber($toLng);
        if (
            $lat1 === null || $lng1 === null || $lat2 === null || $lng2 === null
            || !FacilityLocation::isValidPosition($lat1, $lng1)
            || !FacilityLocation::isValidPosition($lat2, $lng2)
        ) {
            return null;
        }

        $deltaLat = deg2rad($lat2 - $lat1);
        $deltaLng = deg2rad($lng2 - $lng1);
        $a = sin($deltaLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($deltaLng / 2) ** 2;
        $distance = 2 * self::EARTH_RADIUS_KM * asin(min(1.0, sqrt($a)));

        return round($distance, 3);
    }
}
