<?php

namespace Pterodactyl\Http\Controllers\Api\Client\Servers;

use Pterodactyl\Models\Server;
use Illuminate\Http\JsonResponse;
use Pterodactyl\Facades\Activity;
use Pterodactyl\Models\Allocation;
use Illuminate\Database\ConnectionInterface;
use Pterodactyl\Exceptions\DisplayException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Pterodactyl\Transformers\Api\Client\AllocationTransformer;
use Pterodactyl\Http\Controllers\Api\Client\ClientApiController;
use Pterodactyl\Services\Allocations\FindAssignableAllocationService;
use Pterodactyl\Http\Requests\Api\Client\Servers\Network\GetNetworkRequest;
use Pterodactyl\Http\Requests\Api\Client\Servers\Network\NewAllocationRequest;
use Pterodactyl\Http\Requests\Api\Client\Servers\Network\DeleteAllocationRequest;
use Pterodactyl\Http\Requests\Api\Client\Servers\Network\UpdateAllocationRequest;
use Pterodactyl\Http\Requests\Api\Client\Servers\Network\SetPrimaryAllocationRequest;

class NetworkAllocationController extends ClientApiController
{
    /**
     * NetworkAllocationController constructor.
     */
    public function __construct(
        protected readonly ConnectionInterface $connection,
        private FindAssignableAllocationService $assignableAllocationService,
    ) {
        parent::__construct();
    }

    /**
     * Lists all the allocations available to a server and whether
     * they are currently assigned as the primary for this server.
     */
    public function index(GetNetworkRequest $request, Server $server): array
    {
        return $this->fractal->collection($server->allocations)
            ->transformWith($this->getTransformer(AllocationTransformer::class))
            ->toArray();
    }

    /**
     * Set the notes for a server allocation.
     */
    public function update(UpdateAllocationRequest $request, Server $server, Allocation $allocation): array
    {
        [$allocation, $original] = $this->connection->transaction(function () use ($request, $server, $allocation) {
            $server = $this->lockServer($server);
            $allocation = $this->lockAllocation($server, $allocation);
            $original = $allocation->notes;

            $allocation->forceFill(['notes' => $request->input('notes')])->save();

            return [$allocation, $original];
        });

        if ($original !== $allocation->notes) {
            Activity::event('server:allocation.notes')
                ->subject($allocation)
                ->property(['allocation' => $allocation->toString(), 'old' => $original, 'new' => $allocation->notes])
                ->log();
        }

        return $this->fractal->item($allocation)
            ->transformWith($this->getTransformer(AllocationTransformer::class))
            ->toArray();
    }

    /**
     * Set the primary allocation for a server.
     *
     * @throws \Pterodactyl\Exceptions\Model\DataValidationException
     */
    public function setPrimary(SetPrimaryAllocationRequest $request, Server $server, Allocation $allocation): array
    {
        $allocation = $this->connection->transaction(function () use ($server, $allocation) {
            $server = $this->lockServer($server);
            $allocation = $this->lockAllocation($server, $allocation);

            $server->forceFill(['allocation_id' => $allocation->id])->saveOrFail();

            return $allocation;
        });

        Activity::event('server:allocation.primary')
            ->subject($allocation)
            ->property('allocation', $allocation->toString())
            ->log();

        return $this->fractal->item($allocation)
            ->transformWith($this->getTransformer(AllocationTransformer::class))
            ->toArray();
    }

    /**
     * Assign an additional allocation to a server.
     *
     * @throws DisplayException
     */
    public function store(NewAllocationRequest $request, Server $server): array
    {
        $allocation = Activity::event('server:allocation.create')->transaction(function ($log) use ($server) {
            $server = $this->lockServer($server);
            if ($server->allocations()->count() >= $server->allocation_limit) {
                throw new DisplayException('Cannot assign additional allocations to this server: limit has been reached.');
            }

            $allocation = $this->assignableAllocationService->handle($server);

            $log->subject($allocation)->property('allocation', $allocation->toString());

            return $allocation->setRelation('server', $server);
        });

        return $this->fractal->item($allocation)
            ->transformWith($this->getTransformer(AllocationTransformer::class))
            ->toArray();
    }

    /**
     * Delete an allocation from a server.
     *
     * @throws DisplayException
     */
    public function delete(DeleteAllocationRequest $request, Server $server, Allocation $allocation): JsonResponse
    {
        $allocation = $this->connection->transaction(function () use ($server, $allocation) {
            $server = $this->lockServer($server);
            $allocation = $this->lockAllocation($server, $allocation);

            if (empty($server->allocation_limit)) {
                throw new DisplayException('You cannot delete allocations for this server: no allocation limit is set.');
            }

            if ($allocation->id === $server->allocation_id) {
                throw new DisplayException('You cannot delete the primary allocation for this server.');
            }

            $server->allocations()->whereKey($allocation->id)->update([
                'notes' => null,
                'server_id' => null,
            ]);

            return $allocation;
        });

        Activity::event('server:allocation.delete')
            ->subject($allocation)
            ->property('allocation', $allocation->toString())
            ->log();

        return new JsonResponse([], JsonResponse::HTTP_NO_CONTENT);
    }

    private function lockServer(Server $server): Server
    {
        // Lock the server before its allocations so assignment, release and primary selection serialize.
        $server = Server::query()->lockForUpdate()->findOrFail($server->id);
        $server->validateCurrentState();

        return $server;
    }

    private function lockAllocation(Server $server, Allocation $allocation): Allocation
    {
        $allocation = $server->allocations()->lockForUpdate()->find($allocation->id);
        if (is_null($allocation)) {
            throw new NotFoundHttpException('The requested resource was not found for this server.');
        }

        // Use the same server snapshot when transforming the response.
        return $allocation->setRelation('server', $server);
    }
}
