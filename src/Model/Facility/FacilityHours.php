<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 施設の営業時間から、「いま営業中か」「今の営業情報の文」「通常営業時間・定休日の要約」を作るもの。
 * 検索結果のカード（SCR-002 SRC-018）と地図の一覧（SCR-003 MAP-012）で使う。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Facility;

use App\Model\Entity\Facility;
use App\View\FacilityStatuses;
use DateTimeInterface;

/**
 * 営業中判定と営業時間の文言。
 *
 * 判定の順番：
 * 1. 施設が休業中（closed）なら営業情報は出さない（C 部品側でも非表示）。
 * 2. 当日の facility_special_hours（臨時休業・特別営業）があれば、それを優先する。
 * 3. なければ facility_opening_hours の当日の曜日を見る。曜日の行が無いときは
 *    day_of_week = 7（祝日）の行を使う。祝日のときは 7 だけを見る。
 * 4. 行が無い・未確認なら、営業時間は「不明」（isOpen = null）とする。
 *
 * 日またぎの営業（close_time < open_time）は、現状は通常の時間帯として扱わない。
 */
final class FacilityHours
{
    /**
     * 祝日を表す曜日番号（FacilityOpeningHoursTable のバリデーションと同じ）。
     */
    public const HOLIDAY_DAY_OF_WEEK = 7;

    /**
     * PHP の date('w') の曜日番号 => 日本語の短い曜日名。
     *
     * @var list<string>
     */
    private const WEEKDAY_LABELS = ['日', '月', '火', '水', '木', '金', '土'];

    /**
     * 施設 1 件分の営業情報を作る。
     *
     * @param \App\Model\Entity\Facility $facility 関連（facility_opening_hours / facility_special_hours）を含む施設
     * @param \DateTimeInterface $now 判定する日時
     * @param bool $isHoliday 祝日として扱うか（省略時は false）
     * @return array{hours: string, isOpen: bool|null, schedule: string}
     */
    public static function describe(Facility $facility, DateTimeInterface $now, bool $isHoliday = false): array
    {
        if ($facility->get('status') === FacilityStatuses::CLOSED) {
            return ['hours' => '', 'isOpen' => null, 'schedule' => ''];
        }

        $date = $now->format('Y-m-d');
        $time = $now->format('H:i');
        $dayOfWeek = (int)$now->format('w');
        $schedule = self::describeSchedule($facility);

        foreach (self::rows($facility->get('facility_special_hours')) as $row) {
            if (self::dateString($row['target_date'] ?? null) !== $date) {
                continue;
            }
            if ($row['is_closed'] === true) {
                return ['hours' => '本日は臨時休業です', 'isOpen' => false, 'schedule' => $schedule];
            }
            $open = self::timeString($row['open_time'] ?? null);
            $close = self::timeString($row['close_time'] ?? null);
            if ($open !== null && $close !== null) {
                return [
                    'hours' => self::hoursText($open, $close, $time),
                    'isOpen' => $time >= $open && $time <= $close,
                    'schedule' => $schedule,
                ];
            }
        }

        $regular = self::regularRows($facility, $dayOfWeek, $isHoliday);
        if ($regular === []) {
            return ['hours' => '', 'isOpen' => null, 'schedule' => $schedule];
        }

        foreach ($regular as $row) {
            if ($row['is_closed'] === true) {
                return ['hours' => '本日は定休日です', 'isOpen' => false, 'schedule' => $schedule];
            }
        }

        $openTimes = [];
        foreach ($regular as $row) {
            $open = self::timeString($row['open_time'] ?? null);
            $close = self::timeString($row['close_time'] ?? null);
            if ($open === null || $close === null) {
                continue;
            }
            if ($time >= $open && $time <= $close) {
                return [
                    'hours' => self::hoursText($open, $close, $time),
                    'isOpen' => true,
                    'schedule' => $schedule,
                ];
            }
            $openTimes[] = $open;
        }

        $nextOpen = $openTimes === [] ? null : min($openTimes);
        $hours = $nextOpen !== null && $time < $nextOpen
            ? $nextOpen . 'から営業'
            : '本日の営業は終了しました';

        return ['hours' => $hours, 'isOpen' => false, 'schedule' => $schedule];
    }

    /**
     * 当日に使う通常営業時間の行を選ぶ。
     *
     * @param \App\Model\Entity\Facility $facility 施設
     * @param int $dayOfWeek 曜日番号（0=日〜6=土）
     * @param bool $isHoliday 祝日か
     * @return list<array<string, mixed>>
     */
    private static function regularRows(Facility $facility, int $dayOfWeek, bool $isHoliday): array
    {
        $confirmed = [];
        foreach (self::rows($facility->get('facility_opening_hours')) as $row) {
            if ($row['is_unconfirmed'] === true) {
                continue;
            }
            $confirmed[] = $row;
        }

        if ($isHoliday) {
            return self::rowsForDay($confirmed, self::HOLIDAY_DAY_OF_WEEK);
        }

        $weekdayRows = self::rowsForDay($confirmed, $dayOfWeek);
        if ($weekdayRows !== []) {
            return $weekdayRows;
        }

        // その曜日の行が登録されていない施設は、祝日（7）の行を当日の営業時間として使う。
        return self::rowsForDay($confirmed, self::HOLIDAY_DAY_OF_WEEK);
    }

    /**
     * 指定した曜日の行だけを取り出す。
     *
     * @param list<array<string, mixed>> $rows 営業時間の行
     * @param int $dayOfWeek 曜日番号
     * @return list<array<string, mixed>>
     */
    private static function rowsForDay(array $rows, int $dayOfWeek): array
    {
        $result = [];
        foreach ($rows as $row) {
            $day = $row['day_of_week'] ?? null;
            if (is_numeric($day) && (int)$day === $dayOfWeek) {
                $result[] = $row;
            }
        }

        return $result;
    }

    /**
     * 営業中の文言を作る。
     *
     * @param string $open 開店時刻（HH:MM）
     * @param string $close 閉店時刻（HH:MM）
     * @param string $time 現在時刻（HH:MM:SS）
     * @return string
     */
    private static function hoursText(string $open, string $close, string $time): string
    {
        if ($time >= $open && $time <= $close) {
            return '営業中 ' . $close . 'まで';
        }

        return $time < $open ? $open . 'から営業' : '本日の営業は終了しました';
    }

    /**
     * 通常営業時間と定休日の要約を作る。
     *
     * @param \App\Model\Entity\Facility $facility 施設
     * @return string 例：10:00〜18:00・定休日 水
     */
    private static function describeSchedule(Facility $facility): string
    {
        $ranges = [];
        $closedDays = [];
        foreach (self::rows($facility->get('facility_opening_hours')) as $row) {
            if ($row['is_unconfirmed'] === true) {
                continue;
            }
            $day = $row['day_of_week'] ?? null;
            $day = is_numeric($day) ? (int)$day : -1;
            if ($row['is_closed'] === true) {
                if ($day >= 0 && $day <= 6) {
                    $closedDays[$day] = self::WEEKDAY_LABELS[$day];
                }
                continue;
            }
            $open = self::timeString($row['open_time'] ?? null);
            $close = self::timeString($row['close_time'] ?? null);
            if ($open !== null && $close !== null) {
                $text = $open . '〜' . $close;
                if (!in_array($text, $ranges, true)) {
                    $ranges[] = $text;
                }
            }
        }

        if ($ranges === []) {
            return '';
        }
        ksort($closedDays);
        $closedText = $facility->get('is_all_year_open') === true
            ? '年中無休'
            : ($closedDays === [] ? '' : '定休日 ' . implode('・', $closedDays));

        return implode(' / ', array_slice($ranges, 0, 3))
            . ($closedText !== '' ? '・' . $closedText : '');
    }

    /**
     * CakePHP のコレクション・配列を、連想配列の行の一覧にする。
     *
     * @param mixed $value 関連の値
     * @return list<array<string, mixed>>
     */
    private static function rows(mixed $value): array
    {
        $result = [];
        if ($value === null) {
            return $result;
        }
        $items = is_iterable($value) ? $value : [$value];
        foreach ($items as $item) {
            if (is_array($item)) {
                $result[] = $item;
            } elseif (is_object($item) && method_exists($item, 'toArray')) {
                $array = $item->toArray();
                if (is_array($array)) {
                    $result[] = $array;
                }
            }
        }

        return $result;
    }

    /**
     * 日付の値を Y-m-d の文字にする。
     *
     * @param mixed $value 日付
     * @return string|null
     */
    private static function dateString(mixed $value): ?string
    {
        if ($value instanceof DateTimeInterface || (is_object($value) && method_exists($value, 'format'))) {
            return $value->format('Y-m-d');
        }

        return is_string($value) && preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $value) === 1 ? $value : null;
    }

    /**
     * 時刻の値を HH:MM の文字にする。
     *
     * @param mixed $value 時刻
     * @return string|null
     */
    private static function timeString(mixed $value): ?string
    {
        if ($value instanceof DateTimeInterface || (is_object($value) && method_exists($value, 'format'))) {
            return $value->format('H:i');
        }
        if (is_string($value) && preg_match('/\A(\d{2}:\d{2})(:\d{2})?\z/', $value, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }
}
