<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * expert_applications（専門家資格申請）テーブルの1件分を表す Entity です。
 * この1件は専門家として登録する申請内容と審査状況です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ExpertApplication Entity
 *
 * @property int $id
 * @property int $user_id
 * @property int $qualification_id
 * @property string $certificate_number
 * @property \Cake\I18n\Date|null $expires_on
 * @property string $status
 * @property string|null $rejection_reason
 * @property int|null $reviewer_user_id
 * @property \Cake\I18n\DateTime|null $reviewed
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Qualification $qualification
 * @property \App\Model\Entity\User $reviewer_user
 * @property \App\Model\Entity\ExpertApplicationDocument[] $expert_application_documents
 */
class ExpertApplication extends Entity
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
        'qualification_id' => true,
        'certificate_number' => true,
        'expires_on' => true,
        'status' => true,
        'rejection_reason' => true,
        'reviewer_user_id' => true,
        'reviewed' => true,
        'created' => true,
        'modified' => true,
        'user' => true,
        'qualification' => true,
        'reviewer_user' => true,
        'expert_application_documents' => true,
    ];
}
