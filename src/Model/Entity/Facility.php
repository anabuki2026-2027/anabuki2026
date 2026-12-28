<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facilities（施設基本情報）テーブルの1件分を表す Entity です。
 * この1件は施設の名称・概要などの基本情報です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Facility Entity
 *
 * @property int $id
 * @property string $facility_code
 * @property string $facility_name
 * @property int $facility_category_id
 * @property string $description
 * @property string|null $phone_number
 * @property string|null $budget
 * @property bool $is_all_year_open
 * @property string $status
 * @property \Cake\I18n\Date|null $reopen_date
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\FacilityCategory $facility_category
 * @property \App\Model\Entity\FacilityLocation $facility_location
 * @property \App\Model\Entity\FacilityPetCondition $facility_pet_condition
 * @property \App\Model\Entity\FacilityAccessibility $facility_accessibility
 * @property \App\Model\Entity\FacilityOpeningHour[] $facility_opening_hours
 * @property \App\Model\Entity\FacilitySpecialHour[] $facility_special_hours
 * @property \App\Model\Entity\FacilityPhoto[] $facility_photos
 * @property \App\Model\Entity\FacilityManager[] $facility_managers
 */
class Facility extends Entity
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
        'facility_code' => true,
        'facility_name' => true,
        'facility_category_id' => true,
        'description' => true,
        'phone_number' => true,
        'budget' => true,
        'is_all_year_open' => true,
        'status' => true,
        'reopen_date' => true,
        'created' => true,
        'modified' => true,
        'facility_category' => true,
        'facility_location' => true,
        'facility_pet_condition' => true,
        'facility_accessibility' => true,
        'facility_opening_hours' => true,
        'facility_special_hours' => true,
        'facility_photos' => true,
        'facility_managers' => true,
    ];
}
