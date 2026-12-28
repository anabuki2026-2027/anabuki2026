<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_opening_hours（施設営業時間 (通常)）テーブルの1件分を表す Entity です。
 * この1件は通常の営業時間（曜日ごと）です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * FacilityOpeningHour Entity
 *
 * @property int $id
 * @property int $facility_id
 * @property int $day_of_week
 * @property \Cake\I18n\Time|null $open_time
 * @property \Cake\I18n\Time|null $close_time
 * @property bool $is_closed
 * @property bool $is_unconfirmed
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Facility $facility
 */
class FacilityOpeningHour extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'facility_id' => true,
        'day_of_week' => true,
        'open_time' => true,
        'close_time' => true,
        'is_closed' => true,
        'is_unconfirmed' => true,
        'created' => true,
        'modified' => true,
        'facility' => true,
    ];
}
