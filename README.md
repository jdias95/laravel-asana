# Laravel Asana

[![Latest version](https://img.shields.io/packagist/v/jdias95/laravel-asana)](https://packagist.org/packages/jdias95/laravel-asana)
[![Tests](https://img.shields.io/github/actions/workflow/status/jdias95/laravel-asana/tests.yml?branch=main&label=tests)](https://github.com/jdias95/laravel-asana/actions/workflows/tests.yml)

A typed Laravel package for the [Asana API](https://developers.asana.com/reference/rest-api-reference), with webhook support. It covers everything from tasks and projects to goals, custom fields and audit logs, except Asana Command, which is still in early access.

Asana [no longer supports its own PHP SDK](https://developers.asana.com/docs/php). This package is generated from Asana's own API specification.

```php
use Asana\Facades\Asana;

$task = Asana::tasks()->create(['workspace' => $workspaceGid, 'name' => 'Launch', 'due_on' => '2027-03-01']);

foreach (Asana::tasks()->getForProject($projectGid, fields: ['name', 'assignee.name']) as $task) {
    echo "{$task->name} {$task->assignee?->name}";
}
```

Your editor completes every method, parameter and property, and Larastan can check them.

## Installation

You need PHP 8.4 and Laravel 13.10, or newer.

```bash
composer require jdias95/laravel-asana
```

Create a [personal access token](https://app.asana.com/0/my-apps) and add it to `.env`:

```ini
ASANA_TOKEN=your-token
```

To check it and find your workspace's ID, run `Asana::workspaces()->getAll()->pluck('name', 'gid')->all()` in Tinker.

To change timeouts or retries, or to choose when [a change Asana has announced](https://developers.asana.com/docs/deprecations) applies to you, publish the config with `php artisan vendor:publish --tag=asana-config`.

## Finding a method

Each group of operations in [Asana's reference](https://developers.asana.com/reference/rest-api-reference) is a method on `Asana`, and each operation is a method on that. The name leaves out what the group already says:

| Asana's reference | This package |
|---|---|
| Get a task | `Asana::tasks()->get($taskGid)` |
| Get multiple tasks | `Asana::tasks()->getAll([...])` |
| Get tasks from a project | `Asana::tasks()->getForProject($projectGid)` |
| Update a task | `Asana::tasks()->update($taskGid, [...])` |
| Add followers to a task | `Asana::tasks()->addFollowers($taskGid, [...])` |

IDs come first, then the data to send, then query options, then the fields to return. Date-times can be Carbon objects. Dates without a time, such as `due_on`, are `YYYY-MM-DD` strings.

Every method links to its page in Asana's reference. To go the other way, search the package for the end of that page's address, such as `addfollowersfortask`.

## Choosing fields

Asana returns [only a few fields](https://developers.asana.com/docs/inputoutput-options) unless you name the ones you want:

```php
$task = Asana::tasks()->get($taskGid, fields: ['name', 'due_on', 'assignee.name', 'followers.name']);

$task->name;
$task->assignee?->name;
$task->followers->pluck('name');
```

A field you did not ask for is null, just like one that is empty. `has()` tells them apart:

```php
$task->has('due_on');     // true: Asana sent it, even if it is null
$task->has('notes');      // false: it was not requested
$task->raw('some.path');  // the value as Asana sent it, for fields this package does not know yet
```

## Custom fields

Values are keyed by the field's ID:

```php
Asana::tasks()->update($taskGid, ['custom_fields' => [
    $textGid => 'Signed',
    $choiceGid => $optionGid,              // several choices or people: a list of IDs
    $dateGid => ['date' => '2027-03-01'],  // or ['date_time' => Date::now()]
    $numberGid => null,                    // clears the field
]]);

$task = Asana::tasks()->get($taskGid, fields: ['custom_fields.name', 'custom_fields.display_value']);
$task->custom_fields->firstWhere('name', 'Status')?->display_value;

Asana::tasks()->search($workspaceGid, ["custom_fields.{$choiceGid}.value" => $optionGid]);
```

To find the IDs of a project's fields and their options:

```php
Asana::customFieldSettings()->getForProject($projectGid, fields: ['custom_field.name', 'custom_field.enum_options.name']);
```

## Lists

Lists with pages are lazy collections. Each page of 100 is requested only when you reach it, so this makes one request:

```php
$tasks = Asana::tasks()->getForProject($projectGid)->take(10);
```

Looping over a lazy list twice requests it twice. Use `collect()` to keep the results:

```php
$tasks = Asana::tasks()->getForProject($projectGid)->collect();
```

`limit` sets the size of each page, not of the whole list. Asana itself cuts a few lists short without saying so:

- `search()` returns only one page. Pass `'limit' => 100` to make it as long as Asana allows.
- `users()->getForWorkspace()` and `getForTeam()` stop at 2,000 people. `users()->getAll(['workspace' => $workspaceGid])` returns everyone.

## Errors and retries

Every failed request throws an `AsanaException`. The common ones have their own class: `ValidationException`, `AuthenticationException`, `PaymentRequiredException`, `ForbiddenException`, `NotFoundException`, `RateLimitException`, `ConnectionFailedException` and `WebhookException`.

```php
use Asana\Exceptions\AsanaException;
use Asana\Exceptions\NotFoundException;

try {
    $task = Asana::tasks()->get($taskGid);
} catch (NotFoundException) {
    $task = null;
} catch (AsanaException $exception) {
    report($exception);
    $exception->errors();    // every message Asana sent
    $exception->response;    // the full response, if there was one
}
```

Import these classes, as above, or start them with a backslash. PHP does not warn about a class it cannot find in a `catch`: it just never catches anything.

Requests are tried up to three times. When Asana [limits your requests](https://developers.asana.com/docs/rate-limits), the package waits as long as Asana asks. If that is more than a minute, it throws instead. After a server error or a dropped connection it tries again, except for POST requests, such as creating something, because the first attempt may have worked.

In a queued job, let the queue do the waiting instead:

```php
use Asana\Exceptions\RateLimitException;

public function handle(): void
{
    try {
        Asana::tasks()->retry(1)->update($this->taskGid, ['completed' => true]);
    } catch (RateLimitException $exception) {
        $this->release($exception->retryAfter() ?: 60);
    }
}
```

`retry()` and `timeout()` apply to the calls that follow them.

## Several accounts

```php
Asana::withToken($user->asana_token)->tasks()->getAll(['assignee' => 'me', 'workspace' => $workspaceGid]);
```

This does not change the default token, so it is safe in queue workers and Octane. Changing `asana.token` in the config while the app runs has no effect.

OAuth access tokens work too. They [last an hour](https://developers.asana.com/docs/oauth), and this package does not refresh them.

## Files

Pass the file's contents, not its path. For large files, pass an open stream instead and allow more time:

```php
Asana::attachments()->upload($taskGid, File::get($path), 'report.pdf');

if ($stream = Storage::readStream('recording.mp4')) {
    Asana::attachments()->timeout(300)->upload($taskGid, $stream, 'recording.mp4');
}

Asana::attachments()->attachUrl($taskGid, 'https://example.com', 'Our website');
```

## Batches

Up to 10 requests in one. Each result has its own status, and one that failed does not throw:

```php
$results = Asana::batch()->submit(['actions' => [
    ['method' => 'get', 'relative_path' => "/tasks/{$taskGid}"],
    ['method' => 'put', 'relative_path' => "/tasks/{$otherGid}", 'data' => ['completed' => true]],
]]);

$failed = $results->filter(fn ($result) => $result->status_code >= 400);
```

## Webhooks

Turn them on by choosing an address in `.env`, then add the table:

```ini
ASANA_WEBHOOK_PATH=asana/webhook
```

```bash
php artisan vendor:publish --tag=asana-migrations
php artisan migrate
```

Subscribe to a project or task. A workspace, team, portfolio or goal [needs at least one filter](https://developers.asana.com/docs/webhooks-guide). The package answers Asana's handshake, stores the secret encrypted, and checks the signature of every delivery:

```php
$webhook = Asana::webhooks()->subscribe($projectGid, [
    ['resource_type' => 'task', 'action' => 'changed', 'fields' => ['completed']],
]);

Asana::webhooks()->unsubscribe($webhook->gid);
```

Then listen for changes:

```php
use Asana\Webhooks\AsanaEventReceived;
use Illuminate\Contracts\Queue\ShouldQueue;

class SyncTask implements ShouldQueue
{
    public function handle(AsanaEventReceived $received): void
    {
        $received->event->action;                 // changed, added, removed, deleted or undeleted
        $received->event->resource?->gid;         // what changed
        $received->webhook->resource_gid;         // what you subscribed to
    }
}
```

Good to know:

- **Queue your listeners.** Asana expects an answer within 10 seconds. If a listener throws, Asana sends the whole batch again.
- **Do not rely on webhooks alone.** Asana does not promise to deliver every event, and event feeds have the same gaps. If you cannot miss a change, also read the project or task from time to time.
- **Asana calls your app back while `subscribe()` is still running.** Your app must be reachable from the internet and able to answer a second request meanwhile. Laravel Herd can. `php artisan serve` cannot on Windows, and elsewhere needs `PHP_CLI_SERVER_WORKERS=4` and `--no-reload`.
- **A webhook can disappear.** Asana deletes one whose deliveries fail for 24 hours. `Asana::webhooks()->getAll(['workspace' => $workspaceGid])` lists those that still exist.
- **Do not call `subscribe()` inside a database transaction.** The handshake arrives on another connection, which cannot see the new row yet.
- **Using a tunnel?** Set `ASANA_WEBHOOK_URL` to its address. Otherwise the package uses `APP_URL`.

`Asana::webhooks()->create()` also exists, for webhooks that another app receives.

## Event feeds

Without a public address, ask Asana what changed since last time:

```php
$page = Asana::events()->getForResource($projectGid, $lastSync);

if ($page->needsFullSync) {
    // There was no sync token yet, or it expired. Read the project again.
}

foreach ($page->events as $event) {
    // ...
}

$lastSync = $page->sync;   // keep this for next time
$page->hasMore;            // true if you can ask again straight away
```

`getForWorkspace()` does the same for a whole workspace, but only with the token of a service account.

## Testing your app

The package uses Laravel's HTTP client, so fake that:

```php
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

Http::fake(['app.asana.com/*' => Http::response(['data' => ['gid' => '1', 'name' => 'Launch']])]);

$task = Asana::tasks()->create(['workspace' => '2', 'name' => 'Launch']);

Http::assertSent(fn (Request $request) => $request['data']['name'] === 'Launch');
```

Even a faked request needs a token, so add `<env name="ASANA_TOKEN" value="test"/>` to `phpunit.xml`. Every reply needs `data`: a record with a `gid`, a list of them, or `[]` when the method returns nothing.

## Larastan

Level 5 reports values of the wrong type in the arrays you pass. To also report misspelled keys, include [bleeding edge](https://phpstan.org/blog/what-is-bleeding-edge) in `phpstan.neon`:

```neon
includes:
    - phar://phpstan.phar/conf/bleedingEdge.neon
```

The options of `search()` are not checked, because they can include custom fields.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Changes are listed in [CHANGELOG.md](CHANGELOG.md).

## License

[MIT](LICENSE). Not affiliated with Asana, Inc.
