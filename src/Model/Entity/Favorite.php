<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * favorites（お気に入り）テーブルの1件分を表す Entity です。
 * この1件は会員がお気に入りに登録した施設です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Favorite Entity
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $visitor_key
 * @property int $facility_id
 * @property \Cake\I18n\DateTime|null $created
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Facility $facility
 */
class Favorite extends Entity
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
        'visitor_key' => true,
        'facility_id' => true,
        'created' => true,
        'user' => true,
        'facility' => true,
    ];
}
