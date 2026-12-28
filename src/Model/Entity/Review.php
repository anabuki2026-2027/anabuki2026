<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * reviews（一般口コミ）テーブルの1件分を表す Entity です。
 * この1件は利用者が投稿した施設の口コミです。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Review Entity
 *
 * @property int $id
 * @property int $facility_id
 * @property int $user_id
 * @property string $rating
 * @property string $comment
 * @property string $status
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Facility $facility
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\ReviewReport[] $review_reports
 */
class Review extends Entity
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
        'rating' => true,
        'comment' => true,
        'status' => true,
        'created' => true,
        'modified' => true,
        'facility' => true,
        'user' => true,
        'review_reports' => true,
    ];
}
