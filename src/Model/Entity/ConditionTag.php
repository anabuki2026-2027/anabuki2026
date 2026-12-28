<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * condition_tags（条件タグマスタ）テーブルの1件分を表す Entity です。
 * この1件は施設が対応する条件のタグ（設備やルールなど）です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ConditionTag Entity
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string|null $category
 * @property int $display_order
 * @property bool $is_active
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\FacilityConditionTag[] $facility_condition_tags
 */
class ConditionTag extends Entity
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
        'code' => true,
        'name' => true,
        'category' => true,
        'display_order' => true,
        'is_active' => true,
        'created' => true,
        'modified' => true,
        'facility_condition_tags' => true,
    ];
}
