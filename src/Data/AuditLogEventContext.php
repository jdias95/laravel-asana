<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class AuditLogEventContext extends AsanaData
{
    public ?string $api_authentication_method;

    public ?string $client_ip_address;

    public ?string $context_type;

    public ?string $oauth_app_name;

    public ?int $on_behalf_of_user_id;

    public ?string $rule_name;

    public ?string $user_agent;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->api_authentication_method = $this->string('api_authentication_method');
        $this->client_ip_address = $this->string('client_ip_address');
        $this->context_type = $this->string('context_type');
        $this->oauth_app_name = $this->string('oauth_app_name');
        $this->on_behalf_of_user_id = $this->integer('on_behalf_of_user_id');
        $this->rule_name = $this->string('rule_name');
        $this->user_agent = $this->string('user_agent');
    }
}
