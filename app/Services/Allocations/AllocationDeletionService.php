<?php

namespace Pterodactyl\Services\Allocations;

use Pterodactyl\Models\Allocation;
use Pterodactyl\Contracts\Repository\AllocationRepositoryInterface;
use Pterodactyl\Exceptions\Service\Allocation\ServerUsingAllocationException;

class AllocationDeletionService
{
    /**
     * AllocationDeletionService constructor.
     */
    public function __construct(private AllocationRepositoryInterface $repository)
    {
    }

    /**
     * Delete an allocation from the database only if it does not have a server
     * that is actively attached to it.
     *
     * @throws ServerUsingAllocationException
     */
    public function handle(Allocation $allocation): int
    {
        $deleted = $this->repository->deleteWhere([
            'id' => $allocation->id,
            'server_id' => null,
        ]);

        if ($deleted === 0) {
            throw new ServerUsingAllocationException(trans('exceptions.allocations.server_using'));
        }

        return $deleted;
    }
}
