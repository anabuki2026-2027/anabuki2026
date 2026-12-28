<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_photos（施設写真）テーブルの1件分を表す Entity です。
 * この1件は施設の写真ファイルと表示順です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * FacilityPhoto Entity
 *
 * @property int $id
 * @property int $facility_id
 * @property string $image_path
 * @property bool $is_main
 * @property int $display_order
 * @property bool $rights_confirmed
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Facility $facility
 */
class FacilityPhoto extends Entity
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
        'image_path' => true,
        'is_main' => true,
        'display_order' => true,
        'rights_confirmed' => true,
        'created' => true,
        'modified' => true,
        'facility' => true,
    ];
}
