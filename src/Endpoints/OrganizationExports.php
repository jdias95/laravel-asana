<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use JDias95\LaravelAsana\Data\OrganizationExport;
use JDias95\LaravelAsana\Endpoint;

final class OrganizationExports extends Endpoint
{
    /**
     * @param  array{organization?: string}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createorganizationexport
     */
    public function create(array $data, array $fields = []): OrganizationExport
    {
        return $this->client->object(OrganizationExport::class, 'POST', '/organization_exports', $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getorganizationexport
     */
    public function get(string $organizationExportGid, array $fields = []): OrganizationExport
    {
        return $this->client->object(OrganizationExport::class, 'GET', $this->path('/organization_exports/?', $organizationExportGid), $this->options, fields: $fields);
    }
}
