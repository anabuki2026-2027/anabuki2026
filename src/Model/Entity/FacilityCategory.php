<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_categories テーブルの 1 件分（施設カテゴリ 1 件分）をあつかうファイル。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * FacilityCategory Entity
 *
 * @property int $id
 * @property string $name
 * @property int $display_order
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 * @property \App\Model\Entity\Facility[] $facilities
 */
class FacilityCategory extends Entity
{
    /**
     * newEntity() / patchEntity() で、まとめて代入してよい項目。
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'name' => true,
        'display_order' => true,
        'created' => false,
        'modified' => false,
        'id' => false,
        'facilities' => false,
    ];
}
