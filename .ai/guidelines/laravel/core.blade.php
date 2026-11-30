@php
/** @var \Laravel\Boost\Install\GuidelineAssist $assist */
@endphp
# Do Things the Laravel Way

- Use `{{ $assist->artisanCommand('make:') }}` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `{{ $assist->artisanCommand('list') }}` and check their parameters with `{{ $assist->artisanCommand('[command] --help') }}`.
- If you're creating a generic PHP class, use `{{ $assist->artisanCommand('make:class') }}`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

@scoped(['app/Models/**'])
### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `{{ $assist->artisanCommand('make:model --help') }}` to check the available options.
@endscoped

@scoped(['app/Http/**', 'routes/**'])
## Responses

- There is no `routes/api.php` and no Eloquent API Resources: web controllers return `Inertia::render()` with props shaped in PHP arrays (`.ai/rules/inertia-props.md`). The MCP server lives in `routes/ai.php` and `app/Mcp` (`.ai/rules/mcp.md`).
@endscoped

## URL Generation
- Vue and TypeScript reach routes only through Wayfinder imports from `@/actions/` or `@/routes/` (`.ai/rules/wayfinder.md`), never a hardcoded path.
- PHP uses named routes: `to_route()`, `redirect()->route()` and `route()`.

@scoped(['tests/**'])
## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `{{ $assist->artisanCommand('make:test [options] {name}') }}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.
@endscoped
