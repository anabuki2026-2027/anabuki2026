<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 専門家評価の 5 観点（安全性・快適性・清潔さ・設備・対応）の値・名前・順番と、点数の表示の形を 1 か所にまとめたもの。
 * 設計書 SCR-014 の RLS-011（専門家評価カード表示）・RLS-005（5 観点の集計表示）、SCR-015 の EXP-006（5 観点評価入力）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * 専門家評価の 5 観点。
 *
 * RLS-005 に「SCR-015 と同じ評価観点・順序で集計」とあるので、カード（RLS-011）、評価概要（RLS-005）、
 * 専門家評価の入力（SCR-015 の EXP-006）は、どれもこのクラスの名前と順番を使う。
 *
 * 観点の名前は、モックと設計書 EXP-006 の「現行モック」の 5 つ（安全性、快適性、清潔さ、設備、対応）。
 * 正式な名前と判断の基準は JDLI の監修で決まる（EXP-006）。値（safety など）は仮で、B・F チームの項目名と合わせる。
 * 決まったら、LABELS だけを書きかえる。
 */
final class ExpertViewpoints
{
    /**
     * 観点（値 => 表示する名前）。並びが、画面の順番になる。
     */
    public const LABELS = [
        'safety' => '安全性',
        'comfort' => '快適性',
        'cleanliness' => '清潔さ',
        'facilities' => '設備',
        'service' => '対応',
    ];

    /**
     * 1 つの観点で選べるいちばん低い点数（EXP-006「各値は整数 1～5」）。
     */
    public const MIN_SCORE = 1;

    /**
     * 1 つの観点で選べるいちばん高い点数（EXP-006「各値は整数 1～5」）。
     */
    public const MAX_SCORE = 5;

    /**
     * 観点ごとの、1～5 点の判断の基準（観点の値 => [点数 => 基準の文]）。
     *
     * EXP-006「入力支援」で、入力の画面（templates/element/expert_viewpoint_inputs.php）に出す。
     * 基準は JDLI の監修で決まる（SCR-015 No.5）ので、今は空。空の観点には、基準の表示を出さない。
     * 決まったら、次の形で書き足す。
     *
     *     'safety' => [
     *         1 => '（1 点の基準）',
     *         2 => '（2 点の基準）',
     *         ...
     *         5 => '（5 点の基準）',
     *     ],
     *
     * @var array<string, array<int, string>>
     */
    public const CRITERIA = [];

    /**
     * 点数を表示の形にする。
     *
     * - 整数（1 人の評価の各観点。EXP-006 で 1〜5 の整数）：そのまま（例：4）
     * - 小数（平均・総合値）：小数第 1 位まで（例：4.3。RLS-003・005「表示単位」）
     * - 数でないとき（null など）：null。画面では「未評価」と出し、0 と区別する（RLS-005「0 件時」）
     *
     * 点数の計算（平均など）はしない。計算は B チームの担当（RLS-003・005）。
     *
     * @param mixed $score 点数
     * @return string|null 表示する文字。数でないときは null
     */
    public static function format(mixed $score): ?string
    {
        if (is_int($score)) {
            return (string)$score;
        }
        if (is_float($score) || (is_string($score) && is_numeric($score))) {
            return number_format((float)$score, 1);
        }

        return null;
    }
}
