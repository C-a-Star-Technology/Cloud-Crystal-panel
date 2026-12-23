<?php

namespace Pterodactyl\Http\Requests\Api\Client\Account;

use Pterodactyl\Models\User;
use Illuminate\Container\Container;
use Illuminate\Contracts\Hashing\Hasher;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Pterodactyl\Http\Requests\Api\Client\ClientApiRequest;
use Pterodactyl\Exceptions\Http\Base\InvalidPasswordProvidedException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

class UpdateEmailRequest extends ClientApiRequest
{
    private const EMAIL_UPDATE_THROTTLE = 60 * 60 * 24;

    /**
     * @throws InvalidPasswordProvidedException
     */
    public function authorize(): bool
    {
        if (!parent::authorize()) {
            return false;
        }

        $hasher = Container::getInstance()->make(Hasher::class);

        // Verify password matches when changing password or email.
        if (!$hasher->check($this->input('password'), $this->user()->password)) {
            throw new InvalidPasswordProvidedException(trans('validation.internal.invalid_password'));
        }

        // Charge each attempt before the uniqueness check can reveal whether the email is in use.
        // The lock keeps the check and increment together, including on the file cache.
        $key = "user:update-email:{$this->user()->uuid}";
        $allowed = Cache::lock("$key:lock", 10)->get(static function () use ($key): bool {
            if (RateLimiter::tooManyAttempts($key, 3)) {
                return false;
            }

            return RateLimiter::hit($key, self::EMAIL_UPDATE_THROTTLE) > 0;
        });

        if (!$allowed) {
            throw new TooManyRequestsHttpException(message: 'Too many attempts to change your email address. Please try again later.');
        }

        return true;
    }

    public function rules(): array
    {
        $rules = User::getRulesForUpdate($this->user());

        return ['email' => $rules['email']];
    }
}
