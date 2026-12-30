<?php

namespace Asana\Concerns;

use Asana\Data\Attachment;
use Asana\Endpoints\Attachments;
use Asana\Exceptions\AsanaException;
use Illuminate\Support\Arr;

/** @mixin Attachments */
trait UploadsAttachments
{
    /**
     * Attaches a file to a task, project or project brief.
     *
     * @param  resource|string  $contents  the file's contents or an open stream, not its path
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createattachmentforobject
     */
    public function upload(string $parentGid, mixed $contents, string $filename, array $fields = []): Attachment
    {
        // Asana's documentation says to URL-encode "filename", but then the file keeps that encoded name. "filename*" works for any name.
        $disposition = 'form-data; name="file"; filename*=UTF-8\'\''.rawurlencode($filename);

        return $this->attach([
            ['name' => 'parent', 'contents' => $parentGid],
            ['name' => 'file', 'contents' => $this->replayable($contents), 'filename' => $filename, 'headers' => ['Content-Disposition' => $disposition]],
        ], $fields);
    }

    /**
     * Attaches a link to a task, project or project brief.
     *
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createattachmentforobject
     */
    public function attachUrl(string $parentGid, string $url, string $name, array $fields = []): Attachment
    {
        return $this->attach([
            ['name' => 'resource_subtype', 'contents' => 'external'],
            ['name' => 'parent', 'contents' => $parentGid],
            ['name' => 'url', 'contents' => $url],
            ['name' => 'name', 'contents' => $name],
        ], $fields);
    }

    /**
     * A stream from the network can be read only once, so a retry would send an empty file. A temporary copy can be read again.
     *
     * @param  resource|string  $contents
     * @return resource|string
     */
    private function replayable(mixed $contents): mixed
    {
        if (is_string($contents) || stream_get_meta_data($contents)['seekable']) {
            return $contents;
        }

        $copy = fopen('php://temp', 'w+b') ?: throw new AsanaException('Could not make a temporary copy of the file.');
        stream_copy_to_stream($contents, $copy);
        rewind($copy);

        return $copy;
    }

    /**
     * @param  list<array{name: string, contents: resource|string, filename?: string, headers?: array<string, string>}>  $parts
     * @param  list<string>  $fields
     */
    private function attach(array $parts, array $fields): Attachment
    {
        return new Attachment(Arr::wrap(Arr::get($this->client->multipart('/attachments', $this->options, $parts, $fields), 'data')));
    }
}
