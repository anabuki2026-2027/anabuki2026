<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 地図検索の状態（中心・拡大率・検索範囲）を URL に残すときの決まりと、地図検索の URL の作り方を 1 か所にまとめたもの。
 * 設計書 SCR-003 の MAP-014（地図状態のURL管理）で使う。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * 地図検索の URL。
 *
 * 【URL に残すもの】（C チーム決定事項 11）
 * | 名前     | 中身         | 正しい値                                             | 正しくないとき             |
 * | lat・lng | 地図の中心   | FacilityLocation の範囲。小数 3 けた（約 100m）に丸める | 2 つとも外し、zoom も外す |
 * | zoom     | 拡大率       | ZOOM_MIN～ZOOM_MAX の整数。中心があるときだけ        | 外す                       |
 * | range    | 検索範囲(km) | MapRange::VALUES                                     | 外す（初期値になる）       |
 *
 * 端末の現在地と、選んでいるピンは、URL に残さない。
 * 検索条件（q など）はそのまま残す。値が正しいかは D チームが確かめる。
 * D チームも、受け取った値を確かめるときに normalize() を使える（MAP-014「不正値」）。
 */
final class MapUrl
{
    /**
     * 地図検索の場所。最終的なルートは未定（SCR-003 No.1、チーム横断 X-13）なので仮。
     */
    public const PATH = '/map';

    /**
     * 地図の位置の条件の名前。
     */
    public const POSITION_KEYS = ['lat', 'lng', 'zoom'];

    /**
     * 地図の状態の条件の名前（位置と検索範囲）。
     */
    public const STATE_KEYS = ['lat', 'lng', 'zoom', 'range'];

    /**
     * 地図では使わない条件の名前。view は場所（PATH）で分かり、sort・page はリストだけで使う（C チーム決定事項 7）。
     */
    private const UNUSED_KEYS = ['view', 'sort', 'page'];

    /**
     * 中心の座標の、小数点より下のけた数。
     */
    public const DECIMALS = 3;

    /**
     * 拡大率の最小値（仮。地図の提供元が決まったら見直す）。
     */
    public const ZOOM_MIN = 5;

    /**
     * 拡大率の最大値（仮）。
     */
    public const ZOOM_MAX = 18;

    /**
     * URL の条件を、残してよい形にそろえる。
     *
     * @param array<mixed> $query URL の条件
     * @return array<mixed> 地図の状態を正しい値だけにした条件
     */
    public static function normalize(array $query): array
    {
        $normalized = array_diff_key($query, array_flip([...self::STATE_KEYS, ...self::UNUSED_KEYS]));

        $range = self::toInt($query['range'] ?? null);
        if ($range !== null && in_array($range, MapRange::VALUES, true)) {
            $normalized['range'] = (string)$range;
        }

        $lat = FacilityLocation::toNumber($query['lat'] ?? null);
        $lng = FacilityLocation::toNumber($query['lng'] ?? null);
        if ($lat === null || $lng === null || !FacilityLocation::isValidPosition($lat, $lng)) {
            return $normalized;
        }
        $normalized['lat'] = sprintf('%.' . self::DECIMALS . 'F', $lat);
        $normalized['lng'] = sprintf('%.' . self::DECIMALS . 'F', $lng);

        $zoom = self::toInt($query['zoom'] ?? null);
        if ($zoom !== null && $zoom >= self::ZOOM_MIN && $zoom <= self::ZOOM_MAX) {
            $normalized['zoom'] = (string)$zoom;
        }

        return $normalized;
    }

    /**
     * 地図検索の URL を作る。条件は normalize() でそろえる。
     *
     * @param array<mixed> $query URL の条件
     * @return string 例：/map?q=カフェ&range=10（実際は URL 用の文字に変わる）
     */
    public static function build(array $query): string
    {
        $queryString = http_build_query(self::normalize($query));

        return self::PATH . ($queryString !== '' ? '?' . $queryString : '');
    }

    /**
     * 0 以上の整数にする。整数の形でないときは null。
     *
     * @param mixed $value URL の値
     * @return int|null 整数にした値
     */
    private static function toInt(mixed $value): ?int
    {
        if (is_int($value)) {
            return $value;
        }

        return is_string($value) && preg_match('/\A\d{1,3}\z/', $value) ? (int)$value : null;
    }
}
