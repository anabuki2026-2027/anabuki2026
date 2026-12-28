<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_special_hours（日付指定臨時営業時間・特別休業日）テーブルの1件分を表す Entity です。
 * この1件は日付を指定した臨時営業時間や特別休業日です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * FacilitySpecialHour Entity
 *
 * @property int $id
 * @property int $facility_id
 * @property \Cake\I18n\Date $target_date
 * @property \Cake\I18n\Time|null $open_time
 * @property \Cake\I18n\Time|null $close_time
 * @property bool $is_closed
 * @property string|null $note
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Facility $facility
 */
class FacilitySpecialHour extends Entity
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
        'target_date' => true,
        'open_time' => true,
        'close_time' => true,
        'is_closed' => true,
        'note' => true,
        'created' => true,
        'modified' => true,
        'facility' => true,
    ];
}
