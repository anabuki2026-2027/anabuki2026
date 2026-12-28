<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * qualifications（資格マスタ）テーブルの1件分を表す Entity です。
 * この1件は専門家が持つ資格の種類です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Qualification Entity
 *
 * @property int $id
 * @property string $name
 * @property string|null $grade
 * @property int $display_order
 * @property bool $is_active
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\ExpertApplication[] $expert_applications
 */
class Qualification extends Entity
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
        'name' => true,
        'grade' => true,
        'display_order' => true,
        'is_active' => true,
        'created' => true,
        'modified' => true,
        'expert_applications' => true,
    ];
}
