<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_locations（施設位置情報・アクセス）テーブルの1件分を表す Entity です。
 * この1件は施設の住所・位置・アクセス方法です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * FacilityLocation Entity
 *
 * @property int $id
 * @property int $facility_id
 * @property int|null $region_id
 * @property string $prefecture
 * @property string $city
 * @property string|null $address_detail
 * @property string|null $station_name
 * @property int|null $walk_minutes
 * @property string|null $access_text
 * @property string|null $latitude
 * @property string|null $longitude
 * @property bool $is_coordinates_missing
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Facility $facility
 * @property \App\Model\Entity\Region $region
 */
class FacilityLocation extends Entity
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
        'region_id' => true,
        'prefecture' => true,
        'city' => true,
        'address_detail' => true,
        'station_name' => true,
        'walk_minutes' => true,
        'access_text' => true,
        'latitude' => true,
        'longitude' => true,
        'is_coordinates_missing' => true,
        'created' => true,
        'modified' => true,
        'facility' => true,
        'region' => true,
    ];
}
