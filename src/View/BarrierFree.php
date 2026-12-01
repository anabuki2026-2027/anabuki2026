<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 施設のバリアフリー情報の項目（車いす対応トイレ、エレベーター、補助犬向け案内）と、状態（あり・なし・未確認）の
 * 値・名前・順番を 1 か所にまとめたもの。設計書 SCR-016 の SHOP-009（連絡先・アクセス・バリアフリー入力）で使う。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * バリアフリー情報。
 *
 * 使う場所：
 * - 画面（C チーム）：templates/element/facility_contact_inputs.php の選択肢に使う。施設詳細のバリアフリーの表示でも使える。
 * - Model（B チーム）：入力チェックで、正しい状態の値かを確かめるときに isValidStatus() を使える
 *   （SHOP-009 の B の担当：設備状態の許可値を検証する）。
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
}
