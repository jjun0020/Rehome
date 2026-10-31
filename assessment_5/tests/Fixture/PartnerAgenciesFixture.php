<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * PartnerAgenciesFixture
 */
class PartnerAgenciesFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'partner_agency_id' => 1,
                'agency_name' => 'Lorem ipsum dolor sit amet',
                'business_address' => 'Lorem ipsum dolor sit amet',
                'primary_contact_name' => 'Lorem ipsum dolor sit amet',
                'phone_number' => 'Lorem ipsum d',
                'status' => 'Lorem ipsum dolor sit amet',
            ],
        ];
        parent::init();
    }
}
