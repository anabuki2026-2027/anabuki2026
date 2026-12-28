<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * review_reports（口コミ通報管理）テーブルの1件分を表す Entity です。
 * この1件は口コミに対する通報の内容と状態です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ReviewReport Entity
 *
 * @property int $id
 * @property int|null $review_id
 * @property int|null $expert_evaluation_id
 * @property string $reporter_identifier
 * @property string $reason_type
 * @property string|null $reason_detail
 * @property string $status
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Review $review
 * @property \App\Model\Entity\ExpertEvaluation $expert_evaluation
 * @property \App\Model\Entity\ReportActionHistory[] $report_action_histories
 */
class ReviewReport extends Entity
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
        'review_id' => true,
        'expert_evaluation_id' => true,
        'reporter_identifier' => true,
        'reason_type' => true,
        'reason_detail' => true,
        'status' => true,
        'created' => true,
        'modified' => true,
        'review' => true,
        'expert_evaluation' => true,
        'report_action_histories' => true,
    ];
}
