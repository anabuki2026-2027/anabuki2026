<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 施設詳細の口コミ領域のタブ（「専門家評価」「一般口コミ」）の種類・名前・順番と、最初に開くタブの決め方を
 * 1 か所にまとめたもの。設計書 SCR-014 の RLS-007（口コミ種別タブ切り替え）、C チーム決定事項 9 にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\View;

/**
 * 口コミ領域のタブ。
 *
 * 使う場所：
 * - 画面（C チーム）：templates/element/review_tabs.php と review_tab_panel.php が、名前・順番・id・最初のタブに使う。
 * - Controller（D チーム）：URL の tab の値から、最初に開くタブ（$activeTab）を決めるときに resolveActive() を使う。
 *   例：$activeTab = ReviewTabs::resolveActive($this->request->getQuery('tab'), $expertCount, $generalCount);
 * - テスト（G チーム）：最初に開くタブの確認（決定事項 9）に使う。
 *
 * URL の名前（tab）と値（expert・general）は、チーム横断 提案事項の案（D チームと合意前）。
 * 決まったら、下の定数だけを書きかえる。
 */
final class ReviewTabs
{
    /**
     * タブを指定する URL の名前（例：/facilities/1001?tab=general#reviews）。
     */
    public const QUERY_KEY = 'tab';

    /**
     * 専門家評価のタブ。
     */
    public const EXPERT = 'expert';

    /**
     * 一般口コミのタブ。
     */
    public const GENERAL = 'general';

    /**
     * タブの名前。並びが、画面のタブの順番になる。
     * 順番と名前は SCR-004 の DTL-015 にそろえる（C チーム決定事項 9。RLS-007 の「一般の口コミ」「専門家の評価」は使わない）。
     * 「専門家」と「有識者」のどちらの名前にするかは A・D チームと相談中。決まったら、ここだけを書きかえる。
     */
    public const LABELS = [
        self::EXPERT => '専門家評価',
        self::GENERAL => '一般口コミ',
    ];

    /**
     * 正しいタブの値かどうか。
     *
     * @param mixed $value 調べる値（URL の tab の値など）
     * @return bool expert か general なら true
     */
    public static function isValid(mixed $value): bool
    {
        return is_string($value) && array_key_exists($value, self::LABELS);
    }

    /**
     * 最初に開くタブを決める（C チーム決定事項 9）。
     *
     * 1. URL でタブが指定されていれば、それを開く（RLS-007「初期表示」「条件保持」）。
     * 2. 指定がなければ、専門家評価を開く。
     * 3. ただし、専門家評価が 0 件で、一般口コミが 1 件以上あるときは、一般口コミを開く（空の画面を最初に見せない）。
     *
     * @param mixed $requested URL の tab の値。指定がないときや、正しくない値のときは、指定なしとして扱う
     * @param int $expertCount 公開中の専門家評価の件数
     * @param int $generalCount 公開中の一般口コミの件数
     * @return string expert か general
     */
    public static function resolveActive(mixed $requested, int $expertCount, int $generalCount): string
    {
        if (self::isValid($requested)) {
            return (string)$requested;
        }
        if ($expertCount === 0 && $generalCount > 0) {
            return self::GENERAL;
        }

        return self::EXPERT;
    }

    /**
     * タブの id（例：review-tab-expert）。口コミ領域は 1 ページに 1 つなので、固定の名前にしている。
     * 名前は DTL-015 で作ったタブ（review_tabs.php）と同じ。
     *
     * @param string $type expert か general
     * @return string タブの id
     */
    public static function tabId(string $type): string
    {
        return 'review-tab-' . $type;
    }

    /**
     * タブに対応する一覧（パネル）の id（例：review-panel-expert）。
     *
     * @param string $type expert か general
     * @return string パネルの id
     */
    public static function panelId(string $type): string
    {
        return 'review-panel-' . $type;
    }
}
