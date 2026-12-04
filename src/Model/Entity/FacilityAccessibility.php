<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_accessibilities テーブルの 1 件分（施設のバリアフリー情報 1 件分）をあつかうファイル。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * FacilityAccessibility Entity
 *
 * @property int $id
 * @property int $facility_id
 * @property string $wheelchair_toilet
 * @property string $elevator
 * @property string $assistance_dog_info
 * @property \Cake\I18n\Date|null $confirmed_date
 * @property int|null $confirmed_by_user_id
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 * @property \App\Model\Entity\Facility $facility
 * @property \App\Model\Entity\User|null $confirmed_by_user
 */
class FacilityAccessibility extends Entity
{
    /**
     * newEntity() / patchEntity() で、まとめて代入してよい項目。
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'facility_id' => true,
        'wheelchair_toilet' => true,
        'elevator' => true,
        'assistance_dog_info' => true,
        'confirmed_date' => false, // 確認日は運営側で入れる
        'confirmed_by_user_id' => false, // 確認した運営者はプログラム側で入れる
        'created' => false,
        'modified' => false,
        'id' => false,
        'facility' => false,
        'confirmed_by_user' => false,
    ];
}
