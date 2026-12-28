<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_condition_tags（施設条件タグ中間テーブル）の1件分を表す Entity です。
 * この1件は施設と条件タグの組み合わせ（中間テーブル）です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * FacilityConditionTag Entity
 *
 * @property int $id
 * @property int $facility_id
 * @property int $condition_tag_id
 * @property \Cake\I18n\DateTime|null $created
 *
 * @property \App\Model\Entity\Facility $facility
 * @property \App\Model\Entity\ConditionTag $condition_tag
 */
class FacilityConditionTag extends Entity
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
        'condition_tag_id' => true,
        'created' => true,
        'facility' => true,
        'condition_tag' => true,
    ];
}
