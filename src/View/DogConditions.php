<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 犬の同伴条件の項目（犬の体格、利用できる場所、犬用の設備）と、状態（対応・条件付き・非対応・未確認、
 * あり・なし・未確認）、リード条件、施設ルール・注意事項の値・名前・順番を 1 か所にまとめたもの。
 * 設計書 SCR-017 の FAC-007（犬の体格・利用可能場所・設備入力）と FAC-008（リード条件・施設ルール・注意事項入力）で使う。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * 犬の同伴条件。
 *
 * 使う場所：
 * - 画面（C チーム）：templates/element/facility_dog_conditions_inputs.php の選択肢に使う。
 *   施設詳細の同伴条件の表示や、検索の絞り込みの選択肢でも使える。
 * - Model（B チーム）：入力チェックで、正しい状態の値かを確かめるときに isValidAcceptance()・isValidEquipment() を使える
 *   （FAC-007 の B の担当：選択肢、状態、組合せを検証する）。リード条件は isValidLeash() を使える
 *   （FAC-008 の B の担当：リード条件の許可値と文章の文字数を検証する）。
 *
 * 項目の値（small、terrace など）は、チーム横断 提案事項の検索の条件（sizes[]・amenities[] の値）にそろえた案
 * （FAC-007「検索連携：SCR-002 の検索条件と同じ選択肢・値を使用する」）。
 * 状態は、チーム横断 提案事項「同伴条件：項目の状態」の案。体格・場所は 4 つ、設備は 3 つ。
 * 入力欄の名前（dog_size_small など）と状態の値（yes など）は仮。B・F チームと決まったら、下の定数だけを書きかえる。
 */
final class DogConditions
{
    /**
     * 犬の体格。並びが、画面の順番になる（モック 24-shop-cond.png「犬のサイズ」の順）。
     */
    public const SIZES = [
        'small' => '小型犬',
        'medium' => '中型犬',
        'large' => '大型犬',
    ];

    /**
     * 利用できる場所（チーム横断 提案事項「検索の選択肢：設備」のうち、場所のもの）。
     */
    public const PLACES = [
        'indoor' => '店内',
        'terrace' => 'テラス席',
        'private_room' => '個室',
    ];

    /**
     * 犬用の設備（チーム横断 提案事項「検索の選択肢：設備」のうち、設備のもの）。
     */
    public const AMENITIES = [
        'dog_run' => 'ドッグラン',
        'water_bowl' => '水飲み場',
        'foot_wash' => '足洗い場',
        'dog_menu' => 'ドッグメニュー',
    ];

    /**
     * 対応（あり）。
     */
    public const YES = 'yes';

    /**
     * 条件付き（ケージに入れる、など条件があれば受け入れる）。検索では「対応」と同じく一致させ、印を付ける案。
     */
    public const CONDITIONAL = 'conditional';

    /**
     * 非対応（なし）。はっきり選んだときだけにする（チーム横断 提案事項「未入力の扱い」）。
     */
    public const NO = 'no';

    /**
     * 未確認。値がないとき（まだ入力していないとき）もこれにする（チーム横断 提案事項「未入力の扱い」）。
     */
    public const UNKNOWN = 'unknown';

    /**
     * 体格・場所の状態の名前。並びが、選択肢の順番になる。
     */
    public const ACCEPTANCES = [
        self::YES => '対応',
        self::CONDITIONAL => '条件付き',
        self::NO => '非対応',
        self::UNKNOWN => '未確認',
    ];

    /**
     * 設備の状態の名前。並びが、選択肢の順番になる。
     */
    public const EQUIPMENTS = [
        self::YES => 'あり',
        self::NO => 'なし',
        self::UNKNOWN => '未確認',
    ];

    /**
     * リード条件の入力欄の名前（仮）。FAC-008「リード条件：運営が定義した条件から 1 つ選択する」。
     */
    public const LEASH_FIELD = 'leash_rule';

    /**
     * リード条件の名前。並びが、選択肢の順番になる（モック 24-shop-cond.png「リード」の 3 つと、未確認）。
     * 値がないとき（まだ入力していないとき）は「未確認」にする（ほかの同伴条件と同じ考え方）。
     */
    public const LEASHES = [
        'always' => '常に着用',
        'indoor' => '店内は着用',
        'not_required' => '不要',
        self::UNKNOWN => '未確認',
    ];

    /**
     * 施設ルールの入力欄の名前（仮）。
     */
    public const RULES_FIELD = 'facility_rules';

    /**
     * 注意事項の入力欄の名前（仮）。
     */
    public const CAUTIONS_FIELD = 'cautions';

    /**
     * 施設ルール・注意事項の最大の文字数（FAC-008「任意、300 文字以内」）。改行は 1 文字として数える。
     */
    public const TEXT_MAX = 300;

    /**
     * 体格の入力欄の名前（仮。例：dog_size_small）。
     *
     * @param string $size 体格の値（SIZES のキーのどれか）
     * @return string 入力欄の名前
     */
    public static function sizeField(string $size): string
    {
        return 'dog_size_' . $size;
    }

    /**
     * 場所の入力欄の名前（仮。例：dog_place_terrace）。
     *
     * @param string $place 場所の値（PLACES のキーのどれか）
     * @return string 入力欄の名前
     */
    public static function placeField(string $place): string
    {
        return 'dog_place_' . $place;
    }

    /**
     * 設備の入力欄の名前（仮。例：dog_amenity_dog_run）。
     *
     * @param string $amenity 設備の値（AMENITIES のキーのどれか）
     * @return string 入力欄の名前
     */
    public static function amenityField(string $amenity): string
    {
        return 'dog_amenity_' . $amenity;
    }

    /**
     * 体格・場所の状態として正しい値かどうか。
     *
     * @param mixed $value 調べる値
     * @return bool ACCEPTANCES にある値なら true
     */
    public static function isValidAcceptance(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::ACCEPTANCES);
    }

    /**
     * 設備の状態として正しい値かどうか。
     *
     * @param mixed $value 調べる値
     * @return bool EQUIPMENTS にある値なら true
     */
    public static function isValidEquipment(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::EQUIPMENTS);
    }

    /**
     * リード条件として正しい値かどうか。
     *
     * @param mixed $value 調べる値
     * @return bool LEASHES にある値なら true
     */
    public static function isValidLeash(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::LEASHES);
    }
}
