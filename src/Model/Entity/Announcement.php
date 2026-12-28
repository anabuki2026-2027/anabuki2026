<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * announcements（お知らせ管理）テーブルの1件分を表す Entity です。
 * この1件は運営から出すお知らせです。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Announcement Entity
 *
 * @property int $id
 * @property string $title
 * @property string $content
 * @property string|null $target_audience
 * @property \Cake\I18n\DateTime|null $publish_start
 * @property \Cake\I18n\DateTime|null $publish_end
 * @property bool $is_important
 * @property string $status
 * @property int $created_by_user_id
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\User $created_by_user
 */
class Announcement extends Entity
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
        'title' => true,
        'content' => true,
        'target_audience' => true,
        'publish_start' => true,
        'publish_end' => true,
        'is_important' => true,
        'status' => true,
        'created_by_user_id' => true,
        'created' => true,
        'modified' => true,
        'created_by_user' => true,
    ];
}
