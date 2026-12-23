<?php

namespace Pterodactyl\Http\Controllers\Api\Client;

use Illuminate\Http\JsonResponse;
use Pterodactyl\Facades\Activity;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Pterodactyl\Http\Requests\Api\Client\ClientApiRequest;
use Pterodactyl\Transformers\Api\Client\UserSSHKeyTransformer;
use Pterodactyl\Http\Requests\Api\Client\Account\StoreSSHKeyRequest;

class SSHKeyController extends ClientApiController
{
    /**
     * Returns all the SSH keys that have been configured for the logged-in
     * user account.
     */
    public function index(ClientApiRequest $request): array
    {
        return $this->fractal->collection($request->user()->sshKeys)
            ->transformWith($this->getTransformer(UserSSHKeyTransformer::class))
            ->toArray();
    }

    /**
     * Stores a new SSH key for the authenticated user's account.
     */
    public function store(StoreSSHKeyRequest $request): array
    {
        $user = $request->user();
        $fingerprint = $request->getKeyFingerprint();

        $model = DB::transaction(function () use ($request, $user, $fingerprint) {
            // Lock the account so registration and revocation serialize even when no key exists yet.
            $user->newQuery()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();

            if ($user->sshKeys()->where('fingerprint', $fingerprint)->exists()) {
                throw ValidationException::withMessages([
                    'public_key' => 'The public key provided already exists on your account.',
                ]);
            }

            return $user->sshKeys()->create([
                'name' => $request->input('name'),
                'public_key' => $request->getPublicKey(),
                'fingerprint' => $fingerprint,
            ]);
        });

        Activity::event('user:ssh-key.create')
            ->subject($model)
            ->property('fingerprint', $fingerprint)
            ->log();

        return $this->fractal->item($model)
            ->transformWith($this->getTransformer(UserSSHKeyTransformer::class))
            ->toArray();
    }

    /**
     * Deletes an SSH key from the user's account.
     */
    public function delete(ClientApiRequest $request): JsonResponse
    {
        $this->validate($request, ['fingerprint' => ['required', 'string']]);

        $user = $request->user();
        $fingerprint = $request->input('fingerprint');

        $keys = DB::transaction(function () use ($user, $fingerprint) {
            $user->newQuery()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();

            $keys = $user->sshKeys()->where('fingerprint', $fingerprint)->get();
            foreach ($keys as $key) {
                $key->delete();
            }

            return $keys;
        });

        foreach ($keys as $key) {
            Activity::event('user:ssh-key.delete')
                ->subject($key)
                ->property('fingerprint', $key->fingerprint)
                ->log();
        }

        return new JsonResponse([], JsonResponse::HTTP_NO_CONTENT);
    }
}
