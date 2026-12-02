<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 施設の所在地に使う、都道府県（47 個）の値・名前・順番と、緯度・経度の有効な範囲を 1 か所にまとめたもの。
 * 設計書 SCR-017 の FAC-004（連絡先・住所・アクセス・位置情報入力）と、SCR-004 の DTL-008（外部地図を開く）で使う。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * 施設の所在地（都道府県と座標の範囲）。
 *
 * 使う場所：
 * - 画面（C チーム）：templates/element/facility_contact_inputs.php の都道府県の選択肢と座標の入力欄、
 *   templates/element/facility_map_link.php の座標の確認に使う。
 * - Model（B チーム）：入力チェックで、正しい都道府県か、座標が範囲の中かを確かめるときに
 *   isValidPrefecture()・isValidPosition() を使える（FAC-004 の B の担当：住所必須項目、緯度・経度の範囲を検証する）。
 *
 * 都道府県の値は、全国地方公共団体コードの都道府県の番号（01 北海道～47 沖縄県）にした案。
 * 並びは北から順（チーム横断 提案事項「地域：47 都道府県を北から順に表示」）で、番号の順と同じ。
 * 検索の条件（prefecture）の値と、B・F チームと決まったら、下の定数を書きかえる。
 */
final class FacilityLocation
{
    /**
     * 都道府県の名前。並びが、選択肢の順番になる（北から順）。
     */
    public const PREFECTURES = [
        '01' => '北海道',
        '02' => '青森県',
        '03' => '岩手県',
        '04' => '宮城県',
        '05' => '秋田県',
        '06' => '山形県',
        '07' => '福島県',
        '08' => '茨城県',
        '09' => '栃木県',
        '10' => '群馬県',
        '11' => '埼玉県',
        '12' => '千葉県',
        '13' => '東京都',
        '14' => '神奈川県',
        '15' => '新潟県',
        '16' => '富山県',
        '17' => '石川県',
        '18' => '福井県',
        '19' => '山梨県',
        '20' => '長野県',
        '21' => '岐阜県',
        '22' => '静岡県',
        '23' => '愛知県',
        '24' => '三重県',
        '25' => '滋賀県',
        '26' => '京都府',
        '27' => '大阪府',
        '28' => '兵庫県',
        '29' => '奈良県',
        '30' => '和歌山県',
        '31' => '鳥取県',
        '32' => '島根県',
        '33' => '岡山県',
        '34' => '広島県',
        '35' => '山口県',
        '36' => '徳島県',
        '37' => '香川県',
        '38' => '愛媛県',
        '39' => '高知県',
        '40' => '福岡県',
        '41' => '佐賀県',
        '42' => '長崎県',
        '43' => '熊本県',
        '44' => '大分県',
        '45' => '宮崎県',
        '46' => '鹿児島県',
        '47' => '沖縄県',
    ];

    /**
     * 緯度の最小値（チーム横断 提案事項「座標の入力」：緯度 20〜46。日本の範囲）。
     */
    public const LAT_MIN = 20.0;

    /**
     * 緯度の最大値。
     */
    public const LAT_MAX = 46.0;

    /**
     * 経度の最小値（チーム横断 提案事項「座標の入力」：経度 122〜154）。
     */
    public const LNG_MIN = 122.0;

    /**
     * 経度の最大値。
     */
    public const LNG_MAX = 154.0;

    /**
     * 小数点より下のけた数（チーム横断 提案事項「座標の入力」：DECIMAL(9,6)）。
     */
    public const DECIMALS = 6;

    /**
     * 正しい都道府県の値かどうか。
     *
     * @param mixed $value 調べる値
     * @return bool PREFECTURES にある値なら true
     */
    public static function isValidPrefecture(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::PREFECTURES);
    }

    /**
     * 座標（緯度・経度）を数にする。数の形でないときは null。
     *
     * @param mixed $value 緯度か経度（文字・数）
     * @return float|null 数にした値
     */
    public static function toNumber(mixed $value): ?float
    {
        if ((is_string($value) || is_float($value) || is_int($value)) && is_numeric($value)) {
            return (float)$value;
        }

        return null;
    }

    /**
     * 緯度・経度の組が、両方とも数で、有効な範囲の中にあるかどうか。
     *
     * @param mixed $lat 緯度
     * @param mixed $lng 経度
     * @return bool 両方が範囲の中なら true
     */
    public static function isValidPosition(mixed $lat, mixed $lng): bool
    {
        $latValue = self::toNumber($lat);
        $lngValue = self::toNumber($lng);

        return $latValue !== null && $lngValue !== null
            && $latValue >= self::LAT_MIN && $latValue <= self::LAT_MAX
            && $lngValue >= self::LNG_MIN && $lngValue <= self::LNG_MAX;
    }
}
