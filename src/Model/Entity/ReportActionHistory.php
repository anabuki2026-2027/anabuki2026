<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * report_action_histories（口コミ通報対応履歴）テーブルの1件分を表す Entity です。
 * この1件は口コミ通報に対する運営の対応履歴です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ReportActionHistory Entity
 *
 * @property int $id
 * @property int $review_report_id
 * @property int $user_id
 * @property string $action_type
 * @property string $judgment_reason
 * @property string|null $previous_status
 * @property string|null $new_status
 * @property \Cake\I18n\DateTime|null $created
 *
 * @property \App\Model\Entity\ReviewReport $review_report
 * @property \App\Model\Entity\User $user
 */
class ReportActionHistory extends Entity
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
        'review_report_id' => true,
        'user_id' => true,
        'action_type' => true,
        'judgment_reason' => true,
        'previous_status' => true,
        'new_status' => true,
        'created' => true,
        'review_report' => true,
        'user' => true,
    ];
}
