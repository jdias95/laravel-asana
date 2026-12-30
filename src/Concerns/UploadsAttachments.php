<?php

namespace JDias95\LaravelAsana\Concerns;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use JDias95\LaravelAsana\Data\Attachment;
use JDias95\LaravelAsana\Endpoints\Attachments;
use JDias95\LaravelAsana\Exceptions\AsanaException;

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
        // Asana wants other characters than plain ASCII encoded, and quotes or line breaks would break the request.
        $needsEncoding = Str::isMatch('/[^\x20-\x7E]|"/', $filename);

        return $this->attach([
            ['name' => 'parent', 'contents' => $parentGid],
            ['name' => 'file', 'contents' => $this->replayable($contents), 'filename' => $needsEncoding ? rawurlencode($filename) : $filename],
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
     * @param  list<array{name: string, contents: resource|string, filename?: string}>  $parts
     * @param  list<string>  $fields
     */
    private function attach(array $parts, array $fields): Attachment
    {
        return new Attachment(Arr::wrap(Arr::get($this->client->multipart('/attachments', $this->options, $parts, $fields), 'data')));
    }
}
