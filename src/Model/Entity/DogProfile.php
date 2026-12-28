<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * dog_profiles（愛犬プロフィール）テーブルの1件分を表す Entity です。
 * この1件は会員ごとの愛犬のプロフィールです。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * DogProfile Entity
 *
 * @property int $id
 * @property int $user_id
 * @property string $dog_name
 * @property int $dog_breed_id
 * @property int $dog_size_id
 * @property string|null $image_path
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\DogBreed $dog_breed
 * @property \App\Model\Entity\DogSize $dog_size
 */
class DogProfile extends Entity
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
        'user_id' => true,
        'dog_name' => true,
        'dog_breed_id' => true,
        'dog_size_id' => true,
        'image_path' => true,
        'created' => true,
        'modified' => true,
        'user' => true,
        'dog_breed' => true,
        'dog_size' => true,
    ];
}
