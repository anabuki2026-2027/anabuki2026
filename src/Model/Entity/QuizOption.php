<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * quiz_options（わんこ知識チェック選択肢）テーブルの1件分を表す Entity です。
 * この1件はクイズの問題に用意された選択肢です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * QuizOption Entity
 *
 * @property int $id
 * @property int $quiz_question_id
 * @property string $option_text
 * @property bool $is_correct
 * @property int $display_order
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\QuizQuestion $quiz_question
 */
class QuizOption extends Entity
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
        'quiz_question_id' => true,
        'option_text' => true,
        'is_correct' => true,
        'display_order' => true,
        'created' => true,
        'modified' => true,
        'quiz_question' => true,
    ];
}
