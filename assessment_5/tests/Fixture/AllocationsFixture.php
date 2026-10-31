<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AllocationsFixture
 */
class AllocationsFixture extends TestFixture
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
                'allocation_id' => 1,
                'request_item_id' => 1,
                'allocated_by' => 1,
                'allocated_at' => '2026-10-28 05:33:45',
                'pickup_deadline' => '2026-10-28 05:33:45',
                'status' => 'Lorem ipsum dolor sit amet',
                'expired_at' => '2026-10-28 05:33:45',
                'collected_at' => '2026-10-28 05:33:45',
                'fulfilment_notes' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
            ],
        ];
        parent::init();
    }
}
