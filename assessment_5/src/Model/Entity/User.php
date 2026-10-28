<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\ORM\Entity;

/**
 * User Entity
 *
 * @property int $user_id
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string $password
 * @property string $role
 * @property string $account_status
 * @property int|null $partner_agency_id
 * @property string|null $phone_number
 * @property string|null $staff_notes
 *
 * @property \App\Model\Entity\PartnerAgency $partner_agency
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
        'first_name' => true,
        'last_name' => true,
        'email' => true,
        'password' => true,
        'role' => true,
        'account_status' => true,
        'partner_agency_id' => true,
        'phone_number' => true,
        'staff_notes' => true,
        'partner_agency' => true,
    ];

    /**
     * Hash password using Cakephp's supported hashing
     */
    protected function _setPassword(string $password): ?string
    {
        if (strlen($password) > 0){
            return (new DefaultPasswordHasher())->hash($password);
        }
        return null;
    }

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array<string>
     */
    protected array $_hidden = [
        'password',
    ];
}
