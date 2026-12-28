<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * expert_evaluations（専門家評価）テーブルの1件分を表す Entity です。
 * この1件は専門家による評価点やコメントです。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ExpertEvaluation Entity
 *
 * @property int $id
 * @property int $facility_id
 * @property int $user_id
 * @property string $rating_safety
 * @property string $rating_comfort
 * @property string $rating_cleanliness
 * @property string $rating_equipment
 * @property string $rating_service
 * @property string|null $comment
 * @property string|null $certification_snapshot
 * @property string $status
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Facility $facility
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\ReviewReport[] $review_reports
 */
class ExpertEvaluation extends Entity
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
        'rating_safety' => true,
        'rating_comfort' => true,
        'rating_cleanliness' => true,
        'rating_equipment' => true,
        'rating_service' => true,
        'comment' => true,
        'certification_snapshot' => true,
        'status' => true,
        'created' => true,
        'modified' => true,
        'facility' => true,
        'user' => true,
        'review_reports' => true,
    ];
}
