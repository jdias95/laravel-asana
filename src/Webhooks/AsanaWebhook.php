<?php

namespace JDias95\LaravelAsana\Webhooks;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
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
#[RouteKey('token')]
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
        return static::query()
            ->whereKey($this->getKey())
            ->whereNull('secret')
            ->where('created_at', '>=', Date::now()->subMinutes(5))
            ->update(['secret' => Crypt::encryptString($secret)]) === 1;
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['secret' => 'encrypted'];
    }
}
