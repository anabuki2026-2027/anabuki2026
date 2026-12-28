<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * search_synonyms（AI相談表記揺れマスタ）テーブルの1件分を表す Entity です。
 * この1件はAI相談で表記が揺れる言葉の統一ルールです。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * SearchSynonym Entity
 *
 * @property int $id
 * @property string $keyword
 * @property string $normalized_code
 * @property string $category_type
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 */
class SearchSynonym extends Entity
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
        'keyword' => true,
        'normalized_code' => true,
        'category_type' => true,
        'created' => true,
        'modified' => true,
    ];
}
