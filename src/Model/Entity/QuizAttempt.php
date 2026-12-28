<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * quiz_attempts（クイズ挑戦記録）テーブルの1件分を表す Entity です。
 * この1件はクイズに挑戦した記録と結果です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * QuizAttempt Entity
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $visitor_key
 * @property int $score
 * @property int $total_questions
 * @property \Cake\I18n\DateTime|null $completed_at
 * @property \Cake\I18n\DateTime|null $created
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\QuizAnswer[] $quiz_answers
 */
class QuizAttempt extends Entity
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
        'score' => true,
        'total_questions' => true,
        'completed_at' => true,
        'created' => true,
        'user' => true,
        'quiz_answers' => true,
    ];
}
