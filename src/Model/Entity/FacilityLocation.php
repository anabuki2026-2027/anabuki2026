<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_locations テーブルの 1 件分（施設の位置情報 1 件分）をあつかうファイル。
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
 * @property \App\Model\Entity\Facility $facility
 * @property \App\Model\Entity\Region|null $region
 */
class FacilityLocation extends Entity
{
    /**
     * newEntity() / patchEntity() で、まとめて代入してよい項目。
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
        'is_coordinates_missing' => false, // プログラム側で判定する
        'created' => false,
        'modified' => false,
        'id' => false,
        'facility' => false,
        'region' => false,
    ];
}
