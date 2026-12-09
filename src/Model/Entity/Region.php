<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * regions テーブルの 1 件分（都道府県・市区町村 1 件分）をあつかうファイル。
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
 * @property \App\Model\Entity\Region|null $parent_region
 * @property \App\Model\Entity\Region[] $child_regions
 * @property \App\Model\Entity\FacilityLocation[] $facility_locations
 */
class Region extends Entity
{
    /**
     * newEntity() / patchEntity() で、まとめて代入してよい項目。
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'parent_id' => true,
        'name' => true,
        'region_code' => true,
        'level' => true,
        'display_order' => true,
        'created' => false,
        'modified' => false,
        'id' => false,
        'parent_region' => false,
        'child_regions' => false,
        'facility_locations' => false,
    ];
}
