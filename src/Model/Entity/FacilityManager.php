<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_managers テーブルの 1 件分（施設管理者の紐付け 1 件分）をあつかうファイル。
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
 * @property \App\Model\Entity\Facility $facility
 * @property \App\Model\Entity\User $user
 */
class FacilityManager extends Entity
{
    /**
     * newEntity() / patchEntity() で、まとめて代入してよい項目。
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'facility_id' => true,
        'user_id' => true,
        'role_scope' => true,
        'created' => false,
        'modified' => false,
        'id' => false,
        'facility' => false,
        'user' => false,
    ];
}
