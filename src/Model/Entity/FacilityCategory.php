<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_categories（施設カテゴリマスタ）テーブルの1件分を表す Entity です。
 * この1件は施設の種類（カテゴリ）です。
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
 *
 * @property \App\Model\Entity\Facility[] $facilities
 */
class FacilityCategory extends Entity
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
        'name' => true,
        'display_order' => true,
        'created' => true,
        'modified' => true,
        'facilities' => true,
    ];
}
