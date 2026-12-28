<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_pet_conditions（施設同伴条件）テーブルの1件分を表す Entity です。
 * この1件は同伴できる犬の条件や注意事項です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * FacilityPetCondition Entity
 *
 * @property int $id
 * @property int $facility_id
 * @property string|null $available_area
 * @property string|null $lead_rule
 * @property string|null $facility_rules
 * @property string|null $notes
 * @property string $status
 * @property \Cake\I18n\DateTime|null $last_confirmed
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Facility $facility
 */
class FacilityPetCondition extends Entity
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
        'available_area' => true,
        'lead_rule' => true,
        'facility_rules' => true,
        'notes' => true,
        'status' => true,
        'last_confirmed' => true,
        'created' => true,
        'modified' => true,
        'facility' => true,
    ];
}
