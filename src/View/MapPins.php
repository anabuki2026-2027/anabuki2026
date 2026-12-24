<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 地図検索で、どの施設を何番のピンにするか（最大 100 件、座標がない施設は出さない）と、距離の書き方をまとめたもの。
 * 施設詳細へのリンクの URL もここで作る。
 * 設計書 SCR-003 の MAP-006（施設ピン表示）と MAP-007（ピン選択・一覧連動）で使う。地図の下の一覧（MAP-012）でも使い、ピンと一覧の番号をそろえる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * 地図のピンにする施設の選び方。
 *
 * 【施設 1 件の項目】（名前は仮。B・D チームと決まったら、numbered() を書きかえる）
 * | 名前     | 中身                             | ないとき               |
 * | code     | 公開用の施設 ID（facility_code） | 空の文字               |
 * | name     | 施設名                           | 「名称未登録」         |
 * | lat・lng | 緯度・経度                       | ピンにしない           |
 * | distance | 中心からの直線距離（km）         | 距離を出さない         |
 */
final class MapPins
{
    /**
     * 1 画面に出すピンの最大の件数（C チーム決定事項 10）。
     */
    public const MAX = 100;

    /**
     * ピンにする施設を選び、1 から番号を付ける。順番は変えない（近い順に並べるのは B チーム）。
     *
     * 座標がない・正しくない施設は、位置を示せないので外す（MAP-005「座標欠損」）。MAX 件を超えた分も外す。
     *
     * @param iterable<mixed> $facilities 施設の並び（中心から近い順）
     * @return array<int, array<string, mixed>> 番号 => 施設
     */
    public static function numbered(iterable $facilities): array
    {
        $pins = [];
        foreach ($facilities as $facility) {
            if (count($pins) >= self::MAX) {
                break;
            }
            if (
                is_array($facility)
                && FacilityLocation::isValidPosition($facility['lat'] ?? null, $facility['lng'] ?? null)
            ) {
                $name = $facility['name'] ?? null;
                $code = $facility['code'] ?? null;
                $pins[count($pins) + 1] = [
                    'name' => is_string($name) && trim($name) !== '' ? trim($name) : '名称未登録',
                    'code' => is_scalar($code) ? (string)$code : '',
                ] + $facility;
            }
        }

        return $pins;
    }

    /**
     * 施設詳細の URL。詳細から地図へ戻れるように、今の検索条件を back[...] に付ける（back_to_search.php）。
     *
     * 施設詳細の URL（/facilities/{施設ID}）は案（チーム横断 提案事項。D チームと合意前）。
     *
     * @param string $code 公開用の施設 ID
     * @param array<mixed> $query 今の URL の条件。戻るときに使う条件は back_to_search.php が選ぶ
     * @return string 施設 ID がないときは空の文字
     */
    public static function detailUrl(string $code, array $query): string
    {
        if ($code === '') {
            return '';
        }

        return '/facilities/' . rawurlencode($code) . '?' . http_build_query(['back' => ['view' => 'map'] + $query]);
    }

    /**
     * 距離の書き方。1km 未満は m（10m 単位）、1km 以上は km（小数 1 けた）にする（MAP-005「単位」）。
     *
     * @param mixed $kilometers 直線距離（km）
     * @return string 例：740m、2.9km。距離が分からないときは空の文字
     */
    public static function distanceLabel(mixed $kilometers): string
    {
        $distance = FacilityLocation::toNumber($kilometers);
        if ($distance === null || $distance < 0) {
            return '';
        }
        $meters = (int)round($distance * 100) * 10;

        return $meters < 1000 ? $meters . 'm' : sprintf('%.1Fkm', $distance);
    }
}
