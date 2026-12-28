<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * users（会員・運営統合テーブル）の1件分を表す Entity です。
 * この1件は会員・運営のアカウント情報です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * User Entity
 *
 * @property int $id
 * @property string $public_user_id
 * @property string $email
 * @property string $password
 * @property string $role
 * @property string $status
 * @property \Cake\I18n\DateTime $terms_agreed_at
 * @property string $terms_version
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\DogProfile $dog_profile
 * @property \App\Model\Entity\AiConversation[] $ai_conversations
 * @property \App\Model\Entity\AuditLog[] $audit_logs
 * @property \App\Model\Entity\EmailVerificationToken[] $email_verification_tokens
 * @property \App\Model\Entity\ExpertApplication[] $expert_applications
 * @property \App\Model\Entity\ExpertEvaluation[] $expert_evaluations
 * @property \App\Model\Entity\FacilityManager[] $facility_managers
 * @property \App\Model\Entity\Favorite[] $favorites
 * @property \App\Model\Entity\LoginAuditLog[] $login_audit_logs
 * @property \App\Model\Entity\PasswordResetToken[] $password_reset_tokens
 * @property \App\Model\Entity\QuizAttempt[] $quiz_attempts
 * @property \App\Model\Entity\ReportActionHistory[] $report_action_histories
 * @property \App\Model\Entity\Review[] $reviews
 */
class User extends Entity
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
        'public_user_id' => true,
        'email' => true,
        'password' => true,
        'role' => true,
        'status' => true,
        'terms_agreed_at' => true,
        'terms_version' => true,
        'created' => true,
        'modified' => true,
        'dog_profile' => true,
        'ai_conversations' => true,
        'audit_logs' => true,
        'email_verification_tokens' => true,
        'expert_applications' => true,
        'expert_evaluations' => true,
        'facility_managers' => true,
        'favorites' => true,
        'login_audit_logs' => true,
        'password_reset_tokens' => true,
        'quiz_attempts' => true,
        'report_action_histories' => true,
        'reviews' => true,
    ];

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array<string>
     */
    protected array $_hidden = [
        'password',
    ];
}
