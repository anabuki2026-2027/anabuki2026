<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_photos テーブルの 1 件分（施設写真 1 枚分）をあつかうファイル。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * FacilityPhoto Entity
 *
 * @property int $id
 * @property int $facility_id
 * @property string $image_path
 * @property bool $is_main
 * @property int $display_order
 * @property bool $rights_confirmed
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 * @property \App\Model\Entity\Facility $facility
 */
class FacilityPhoto extends Entity
{
    /**
     * newEntity() / patchEntity() で、まとめて代入してよい項目。
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'facility_id' => true,
        'image_path' => true,
        'is_main' => true,
        'display_order' => true,
        'rights_confirmed' => false, // 掲載権限の確認は運営側で行う
        'created' => false,
        'modified' => false,
        'id' => false,
        'facility' => false,
    ];
}
