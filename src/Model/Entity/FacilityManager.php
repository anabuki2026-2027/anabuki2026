<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_managers（施設管理者紐付け）テーブルの1件分を表す Entity です。
 * この1件は施設と管理者（会員）の紐付けです。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * FacilityManager Entity
 *
 * @property int $id
 * @property int $facility_id
 * @property int $user_id
 * @property string $role_scope
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Facility $facility
 * @property \App\Model\Entity\User $user
 */
class FacilityManager extends Entity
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
        'user_id' => true,
        'role_scope' => true,
        'created' => true,
        'modified' => true,
        'facility' => true,
        'user' => true,
    ];
}
