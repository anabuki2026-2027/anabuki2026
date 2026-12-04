<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_opening_hours テーブルの 1 件分（曜日ごとの営業時間 1 件分）をあつかうファイル。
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
 * @property \App\Model\Entity\Facility $facility
 */
class FacilityOpeningHour extends Entity
{
    /**
     * newEntity() / patchEntity() で、まとめて代入してよい項目。
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'facility_id' => true,
        'day_of_week' => true,
        'open_time' => true,
        'close_time' => true,
        'is_closed' => true,
        'is_unconfirmed' => false, // 確認状態はプログラム側で判定する
        'created' => false,
        'modified' => false,
        'id' => false,
        'facility' => false,
    ];
}
