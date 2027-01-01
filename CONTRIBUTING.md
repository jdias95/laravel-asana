# Contributing

You need PHP 8.4 and Composer. You do not need an Asana account.

```bash
composer install
composer check
```

`composer check` runs everything that a pull request must pass: Pint, Larastan, Sloppy, and the tests with 100% coverage. Coverage needs Xdebug or PCOV. `composer test` runs the tests without either.

| I want to | Do this |
|---|---|
| Fix the client, webhooks, uploads or event feeds | Edit the class in `src/` with a test. The generator is not involved. |
| Rename a generated method, or skip an operation | Edit `generator/overrides.php`, then `composer generate` |
| Add operations Asana has just released | `composer generate -- --latest` |
| Change how every endpoint or data class looks | Edit `generator/` with a test, then `composer generate` |

## Generated code

`src/Data`, `src/Endpoints`, `src/Facades` and `src/ProvidesEndpoints.php` are written by `composer generate` from [Asana's OpenAPI spec](https://github.com/Asana/openapi). Never edit them by hand: the next run would undo it, and CI checks for it.

Generating needs only an internet connection. It always uses the version of the spec in `generator/spec.json`, unless you add `--latest`. The spec has no license, so it stays in your temporary folder. Do not commit it, or copy its descriptions.

If the generator meets something it does not understand, it stops and names the operation. Most answers go in `generator/overrides.php`, which explains each setting. To write an operation by hand, add it to a trait in `src/Concerns`, then list the operation and the trait there.

## Code

- Use a facade, `Arr`, `Str` or a collection where one does the job. A test checks this.
- Every failure is an `AsanaException`.
- Public lists are collections.

## Versions

- Until 1.0, new operations and fields are a patch release and breaking changes are a minor one, because Composer does not update apps from 0.1 to 0.2 by itself.
- From 1.0, new operations and fields are a minor release, and removing or renaming a method or property is a major one.
- When Asana deprecates an operation, its method stays and gains `@deprecated`.
- If Asana removes something before the next breaking release, move the old method into a trait marked `@deprecated`, or hold the update.
- The generator refuses to rename a released method unless `acceptedRenames` lists it.

## Live tests

These call Asana for real. Run them before each release, in a throwaway workspace:

```bash
ASANA_TEST_TOKEN=... ASANA_TEST_WORKSPACE=... vendor/bin/pest tests/Live
```

## For maintainers

- Every Monday, a workflow opens a pull request if Asana's spec has changed. GitHub does not run checks on it by itself: press "Approve workflows to run".
- GitHub pauses scheduled workflows in a public repository after 60 days without activity. Turn it back on under Actions.
