<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\I18n\FrozenTime;

/**
 * Expire allocations whose 72-hour pickup deadline has passed.
 */
class ExpireAllocationsCommand extends Command
{
    /**
     * Register the command as bin/cake expire_allocations
     */
    public function getDefaultName(): string
    {
        return 'expire_allocations';
    }

    /**
     * No options needed for this command
     */
    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser->setDescription(
            'Expire allocated items past their pickup deadline and return them to Available.'
        );
    }

    /**
     * Find due allocations and expire each one in its own transaction
     */
    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        $allocations = $this->fetchTable('Allocations');
        $requestItems = $this->fetchTable('RequestItems');
        $items = $this->fetchTable('Items');

        $now = FrozenTime::now();

        // only allocations with deadlines that has already passed
        $due = $allocations->find()
            ->where([
                'status' => 'Allocated',
                'pickup_deadline <' => $now,
            ])
            ->all();

        $count = 0;

        foreach ($due as $allocation) {
            // one transaction per allocation so one failure doesn't stop the rest
            $ok = $allocations->getConnection()->transactional(
                function () use ($allocation, $allocations, $requestItems, $items, $now) {
                    // re-read under a lock so a concurrent run can't double-expire
                    $fresh = $allocations->find()
                        ->where(['allocation_id' => $allocation->allocation_id])
                        ->epilog('FOR UPDATE')
                        ->first();

                    // already handled by another run
                    if (!$fresh || $fresh->status !== 'Allocated') {
                        return false;
                    }
                    if ($fresh->pickup_deadline >= $now) {
                        return false;
                    }

                    // use request item to get thte item id for inventory
                    $claim = $requestItems->find()
                        ->where(['request_item_id' => $fresh->request_item_id])
                        ->first();
                    if (!$claim) {
                        return false;
                    }

                    // expire the allocation
                    $fresh->status = 'Expired';
                    $fresh->expired_at = $now;
                    $allocations->saveOrFail($fresh);

                    // expire the request item
                    $claim->status = 'Expired';
                    $requestItems->saveOrFail($claim);

                    // return the item to the inventory via the claim's item_id
                    $item = $items->find()
                        ->where(['item_id' => $claim->item_id])
                        ->first();
                    if ($item) {
                        $item->status = 'Available';
                        $items->saveOrFail($item);
                    }

                    // recompute the parent request from remaining items
                    $this->refreshRequestStatus($claim->request_id);

                    return true;
                }
            );

            if ($ok) {
                $count++;
                $io->out(sprintf(
                    'Expired allocation',
                    $allocation->allocation_id,
                    $allocation->request_item_id
                ));
            }
        }

        $io->success(sprintf('Expired %d allocation(s).', $count));

        return static::CODE_SUCCESS;
    }

    /**
     * Set the parent request status from its item statuses.
     */
    protected function refreshRequestStatus(int $requestId): void
    {
        $requestItems = $this->fetchTable('RequestItems');
        $requests = $this->fetchTable('Requests');

        $total = $requestItems->find()
            ->where(['request_id' => $requestId])
            ->count();

        if ($total === 0) {
            return;
        }

        $allocated = $requestItems->find()
            ->where(['request_id' => $requestId, 'status' => 'Allocated'])
            ->count();

        $cancelled = $requestItems->find()
            ->where(['request_id' => $requestId, 'status' => 'Cancelled'])
            ->count();

        $expired = $requestItems->find()
            ->where(['request_id' => $requestId, 'status' => 'Expired'])
            ->count();

        if ($cancelled + $expired === $total) {
            $status = 'Cancelled';
        } elseif ($allocated === $total) {
            $status = 'Ready for pickup';
        } elseif ($allocated > 0) {
            $status = 'Partially allocated';
        } else {
            return;
        }

        $request = $requests->get($requestId);
        $request->status = $status;
        $requests->saveOrFail($request);
    }
}