<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * FacilityAccessibility Entity
 *
 * @property int $id
 * @property int $facility_id
 * @property string $wheelchair_toilet
 * @property string $elevator
 * @property string $assistance_dog_info
 * @property \Cake\I18n\Date|null $confirmed_date
 * @property int|null $confirmed_by_user_id
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Facility $facility
 * @property \App\Model\Entity\User $confirmed_by_user
 */
class FacilityAccessibility extends Entity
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
        'facility_id' => true,
        'wheelchair_toilet' => true,
        'elevator' => true,
        'assistance_dog_info' => true,
        'confirmed_date' => true,
        'confirmed_by_user_id' => true,
        'created' => true,
        'modified' => true,
        'facility' => true,
        'confirmed_by_user' => true,
    ];
}
