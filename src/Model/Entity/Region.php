<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * regions（地域・エリアマスタ）テーブルの1件分を表す Entity です。
 * この1件は地域・エリアの区分です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Region Entity
 *
 * @property int $id
 * @property int|null $parent_id
 * @property string $name
 * @property string|null $region_code
 * @property int $level
 * @property int $display_order
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Region $parent_region
 * @property \App\Model\Entity\Region[] $child_regions
 * @property \App\Model\Entity\FacilityLocation[] $facility_locations
 */
class Region extends Entity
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
        'parent_id' => true,
        'name' => true,
        'region_code' => true,
        'level' => true,
        'display_order' => true,
        'created' => true,
        'modified' => true,
        'parent_region' => true,
        'child_regions' => true,
        'facility_locations' => true,
    ];
}
