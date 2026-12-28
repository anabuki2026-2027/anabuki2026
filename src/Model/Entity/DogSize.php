<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * dog_sizes（犬サイズマスタ）テーブルの1件分を表す Entity です。
 * この1件は小型・中型・大型などの犬サイズ区分です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * DogSize Entity
 *
 * @property int $id
 * @property string $size_code
 * @property string $name
 * @property int $display_order
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\DogProfile[] $dog_profiles
 * @property \App\Model\Entity\FacilityDogSize[] $facility_dog_sizes
 */
class DogSize extends Entity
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
        'size_code' => true,
        'name' => true,
        'display_order' => true,
        'created' => true,
        'modified' => true,
        'dog_profiles' => true,
        'facility_dog_sizes' => true,
    ];
}
