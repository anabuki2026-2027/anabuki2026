<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 新規会員登録で選ぶ会員区分（飼育者・非飼育者・犬アレルギー・専門家）の、送る値・表示する名前・説明を
 * 1 か所にまとめたもの。設計書 SCR-008 の REG-006（利用者カテゴリ選択）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * 会員区分の選択肢。
 *
 * 使う場所：
 * - 画面（C チーム）：templates/element/register_category_select.php（区分の選択）。
 * - Model・Controller（B・D チーム）：送られた区分が選択肢にあるかを確かめるときに isValid() を使える
 *   （REG-006「エラー時：未選択・許可外値の場合は登録しない」）。専門家を選んだかは EXPERT と比べる。
 *
 * 値（owner など）は仮。一般口コミの絞り込み（ReviewCategories）と同じ値にそろえている。
 * 専門家の値 expert と、画面の表記「専門家」は、チーム横断 提案事項「名称」の案（A・D チームと合意前。モックは「有識者」）。
 * 正式な値と名前は、会員区分のマスタ（B・F チーム）で決まる。決まったら、ここだけを書きかえる。
 */
final class MemberCategories
{
    /**
     * 送る項目の名前（仮。B・F チームの項目名が決まったら書きかえる）。
     */
    public const FIELD = 'category';

    /**
     * 専門家を希望するときの値。選んだときは、資格の入力欄（REG-007）も使う。
     */
    public const EXPERT = 'expert';

    /**
     * 区分の選択肢（値 => 表示する名前）。並びが、画面の順番になる（REG-006「選択肢」と、モック 08-register.png の順）。
     */
    public const LABELS = ReviewCategories::LABELS + [
        self::EXPERT => '専門家',
    ];

    /**
     * 区分ごとの短い説明（値 => 説明）。名前の下に出す（モック 08-register.png のカードの 2 行目）。
     * 専門家の説明は、モックでは「JDLI認定資格を持っている」だが、対象の資格が決まっていない（SCR-008 No.7）ので、
     * 資格の名前を出さない形にした。
     */
    public const DESCRIPTIONS = [
        'owner' => '犬を飼っている',
        'non_owner' => '犬を飼っていない',
        'allergy' => '犬アレルギーがある',
        self::EXPERT => '犬に関わる資格を持っている',
    ];

    /**
     * 選択肢にある区分の値かどうか。
     *
     * @param mixed $value 調べる値（送られてきた category の値など）
     * @return bool 選択肢にある値なら true
     */
    public static function isValid(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::LABELS);
    }
}
