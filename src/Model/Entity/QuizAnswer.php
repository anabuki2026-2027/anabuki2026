<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * quiz_answers（クイズ個別回答履歴）テーブルの1件分を表す Entity です。
 * この1件はクイズの1問ごとの回答内容です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * QuizAnswer Entity
 *
 * @property int $id
 * @property int $quiz_attempt_id
 * @property int $quiz_question_id
 * @property int $selected_option_id
 * @property bool $is_correct
 * @property \Cake\I18n\DateTime|null $created
 *
 * @property \App\Model\Entity\QuizAttempt $quiz_attempt
 * @property \App\Model\Entity\QuizQuestion $quiz_question
 * @property \App\Model\Entity\QuizOption $selected_option
 */
class QuizAnswer extends Entity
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
        'quiz_attempt_id' => true,
        'quiz_question_id' => true,
        'selected_option_id' => true,
        'is_correct' => true,
        'created' => true,
        'quiz_attempt' => true,
        'quiz_question' => true,
        'selected_option' => true,
    ];
}
