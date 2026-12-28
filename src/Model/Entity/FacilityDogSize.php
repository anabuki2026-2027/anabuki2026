<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_dog_sizes（施設対応犬サイズ中間テーブル）の1件分を表す Entity です。
 * この1件は施設が受け入れる犬サイズの組み合わせ（中間テーブル）です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * FacilityDogSize Entity
 *
 * @property int $id
 * @property int $facility_id
 * @property int $dog_size_id
 * @property bool $is_allowed
 * @property string|null $notes
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Facility $facility
 * @property \App\Model\Entity\DogSize $dog_size
 */
class FacilityDogSize extends Entity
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
        'dog_size_id' => true,
        'is_allowed' => true,
        'notes' => true,
        'created' => true,
        'modified' => true,
        'facility' => true,
        'dog_size' => true,
    ];
}
