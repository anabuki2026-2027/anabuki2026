<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facilities テーブルの 1 件分（施設 1 件分）をあつかうファイル。
 * 施設の基本情報と、関連する位置情報・写真などのつながりを持つ。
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
 * @property \App\Model\Entity\FacilityCategory $facility_category
 * @property \App\Model\Entity\FacilityLocation|null $facility_location
 * @property \App\Model\Entity\FacilityPetCondition|null $facility_pet_condition
 * @property \App\Model\Entity\FacilityAccessibility|null $facility_accessibility
 * @property \App\Model\Entity\FacilityOpeningHour[] $facility_opening_hours
 * @property \App\Model\Entity\FacilitySpecialHour[] $facility_special_hours
 * @property \App\Model\Entity\FacilityPhoto[] $facility_photos
 * @property \App\Model\Entity\FacilityManager[] $facility_managers
 */
class Facility extends Entity
{
    /**
     * newEntity() / patchEntity() で、まとめて代入してよい項目。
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
        'status' => false, // 公開状態は運営側で決める
        'reopen_date' => true,
        'created' => false,
        'modified' => false,
        'id' => false,
        'facility_category' => false,
        'facility_location' => false,
        'facility_pet_condition' => false,
        'facility_accessibility' => false,
        'facility_opening_hours' => false,
        'facility_special_hours' => false,
        'facility_photos' => false,
        'facility_managers' => false,
    ];
}
