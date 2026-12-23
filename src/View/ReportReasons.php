<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 口コミ・専門家評価への通報の理由（不適切な表現、事実と異なる内容、個人情報、その他）の値・名前・順番を
 * 1 か所にまとめたもの。設計書 SCR-018 の ADM-009（通報確認への導線）の「理由」で使う。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * 通報の理由。
 *
 * 使う場所：
 * - 画面（C チーム）：templates/element/admin_report_todo.php の「理由」に使う。
 *   口コミ・通報管理（SCR-020）の通報一覧（MOD-002）でも使える。
 * - Model・Controller（B・D チーム）：正しい理由の値かを確かめるときに isValid() を使える。
 *
 * 理由は、チーム横断 提案事項 8「通報」の案（4 種類）。値と名前は、口コミ通報モーダル
 * （templates/element/review_report_modal.php の $defaultReasons）と同じにしている。
 * 値（inappropriate など）は仮。B・F チームと決まったら、ここと review_report_modal.php を合わせて書きかえる。
 */
final class ReportReasons
{
    /**
     * 不適切な表現が含まれている。
     */
    public const INAPPROPRIATE = 'inappropriate';

    /**
     * 事実と異なる内容。
     */
    public const INCORRECT = 'incorrect';

    /**
     * 個人情報が含まれている。
     */
    public const PERSONAL_INFO = 'personal_info';

    /**
     * その他。
     */
    public const OTHER = 'other';

    /**
     * 理由の名前。並びが、表示の順番になる（モック 13-report-popup.png の順）。
     */
    public const LABELS = [
        self::INAPPROPRIATE => '不適切な表現が含まれている',
        self::INCORRECT => '事実と異なる内容',
        self::PERSONAL_INFO => '個人情報が含まれている',
        self::OTHER => 'その他',
    ];

    /**
     * 正しい理由の値かどうか。
     *
     * @param mixed $value 調べる値
     * @return bool LABELS にある値なら true
     */
    public static function isValid(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::LABELS);
    }
}
