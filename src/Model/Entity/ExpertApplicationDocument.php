<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * expert_application_documents（資格証明添付書類）テーブルの1件分を表す Entity です。
 * この1件は専門家資格申請に添付する証明書類です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ExpertApplicationDocument Entity
 *
 * @property int $id
 * @property int $expert_application_id
 * @property string $file_path
 * @property string|null $file_type
 * @property string|null $file_name
 * @property int $display_order
 * @property \Cake\I18n\DateTime|null $created
 *
 * @property \App\Model\Entity\ExpertApplication $expert_application
 */
class ExpertApplicationDocument extends Entity
{
    /**
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'expert_application_id' => true,
        'file_path' => true,
        'file_type' => true,
        'file_name' => true,
        'display_order' => true,
        'created' => true,
        'expert_application' => true,
    ];
}
