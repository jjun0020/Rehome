<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Request Entity
 *
 * @property int $request_id
 * @property int $caseworker_id
 * @property int $partner_agency_id
 * @property string $client_household_suburb
 * @property string $priority
 * @property string $status
 * @property string|null $staff_decision_notes
 * @property string|null $decline_or_closure_reason
 * @property \Cake\I18n\DateTime|null $submitted_at
 * @property string $relevant_circumstances
 * @property string|null $transport_constraints
 *
 * @property \App\Model\Entity\User $caseworker
 * @property \App\Model\Entity\PartnerAgency $partner_agency
 */
class Request extends Entity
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
        'caseworker_id' => false,
        'partner_agency_id' => false,
        'client_household_suburb' => true,
        'priority' => true,
        'status' => false,
        'staff_decision_notes' => true,
        'decline_or_closure_reason' => true,
        'submitted_at' => false,
        'relevant_circumstances' => true,
        'transport_constraints' => true,
        'caseworker' => false,
        'partner_agency' => false,
    ];
}
