<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_pet_conditions テーブルの 1 件分（施設の同伴条件 1 件分）をあつかうファイル。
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
 * @property \App\Model\Entity\Facility $facility
 */
class FacilityPetCondition extends Entity
{
    /**
     * newEntity() / patchEntity() で、まとめて代入してよい項目。
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'facility_id' => true,
        'available_area' => true,
        'lead_rule' => true,
        'facility_rules' => true,
        'notes' => true,
        'status' => false, // 確認状態は運営側で決める
        'last_confirmed' => false, // 最終確認日時はプログラム側で入れる
        'created' => false,
        'modified' => false,
        'id' => false,
        'facility' => false,
    ];
}
