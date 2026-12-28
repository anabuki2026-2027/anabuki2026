<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * quiz_questions（わんこ知識チェック問題）テーブルの1件分を表す Entity です。
 * この1件はわんこ知識チェックの問題文と解説です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * QuizQuestion Entity
 *
 * @property int $id
 * @property string $question_text
 * @property string|null $explanation
 * @property int $display_order
 * @property string $status
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\QuizAnswer[] $quiz_answers
 * @property \App\Model\Entity\QuizOption[] $quiz_options
 */
class QuizQuestion extends Entity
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
        'question_text' => true,
        'explanation' => true,
        'display_order' => true,
        'status' => true,
        'created' => true,
        'modified' => true,
        'quiz_answers' => true,
        'quiz_options' => true,
    ];
}
