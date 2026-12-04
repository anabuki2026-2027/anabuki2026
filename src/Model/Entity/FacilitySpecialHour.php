<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_special_hours テーブルの 1 件分（臨時営業時間・特別休業日 1 件分）をあつかうファイル。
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
 * @property \App\Model\Entity\Facility $facility
 */
class FacilitySpecialHour extends Entity
{
    /**
     * newEntity() / patchEntity() で、まとめて代入してよい項目。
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
        'created' => false,
        'modified' => false,
        'id' => false,
        'facility' => false,
    ];
}
