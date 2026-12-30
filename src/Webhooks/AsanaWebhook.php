<?php

namespace JDias95\LaravelAsana\Webhooks;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;

/**
 * A webhook that this app receives.
 *
 * @property string $token
 * @property string $resource_gid
 * @property string|null $webhook_gid
 * @property string|null $secret
 */
#[Table('asana_webhooks')]
#[Fillable('token', 'resource_gid', 'webhook_gid')]
#[Hidden('secret')]
class AsanaWebhook extends Model
{
    /**
     * Stores the secret of a new webhook, once. Everything is checked in one update,
     * so two requests at the same moment cannot both succeed.
     */
    public function claim(string $secret): bool
    {
        // Encrypted by the cast, so that it is also read back with the same key.
        $encrypted = (clone $this)->forceFill(['secret' => $secret])->getAttributes();

        return static::query()
            ->whereKey($this->getKey())
            ->whereNull('secret')
            ->where('created_at', '>=', Date::now()->subMinutes(5))
            ->update(Arr::only($encrypted, 'secret')) === 1;
    }

    /** Not the #[RouteKey] attribute: the oldest supported Laravel ignores it, and would put the row's number in the address. */
    public function getRouteKeyName(): string
    {
        return 'token';
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['secret' => 'encrypted'];
    }
}
