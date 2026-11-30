@php
/** @var \Laravel\Boost\Install\GuidelineAssist $assist */
@endphp
# Laravel Boost Guidelines

## Foundational Context
This application is a Laravel application. CI, Sail and production run PHP 8.5, but the host CLI runs 8.4, so code must run on PHP 8.4.1: no 8.5-only syntax or functions such as the pipe operator `|>` or `array_first()` / `array_last()`. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `{{ $assist->composerCommand('show --direct') }}` to list direct dependencies with versions, or `{{ $assist->composerCommand('show <vendor/package>') }}` for a single package.
- JS packages: check `package.json` for the installed versions.

@if (! empty(config('boost.purpose')))
Application purpose: {!! config('boost.purpose') !!}

@endif

@if($assist->hasSkillsEnabled())
## Skills Activation
Activate the skill for the area before you edit it, not after you get stuck:
- PHP in `app/**` → `laravel-best-practices`; tests → `testing-best-practices`
- `resources/js/pages/**` and Inertia props → `inertia-vue-development`; Wayfinder imports → `wayfinder-development`
- Tailwind classes → `tailwindcss-development`; a restyle, tokens or dark mode → `openship-ui-development` (Atrament tokens win over Tailwind defaults)
- `app/Mcp/**`, `routes/ai.php` → `mcp-development`; OAuth and Passport → `passport-development`; login, 2FA, passkeys → `fortify-development`
@endif

## Conventions
- Domain names come from `context/foundation/glossary.md`; never use a term it marks _Avoid_. Structure, approach and naming of a new file follow its sibling files and the matching `.ai/rules/*.md`.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts
- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture
- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling
@if($assist->hasComposerScript('dev'))
- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `{{ $assist->nodePackageManagerCommand('run build') }}` or ask the user to run `{{ $assist->nodePackageManagerCommand('run dev') }}` or `{{ $assist->composerCommand('run dev') }}`.
@else
- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `{{ $assist->nodePackageManagerCommand('run build') }}` or ask the user to run `{{ $assist->nodePackageManagerCommand('run dev') }}`.
@endif

## Documentation Files
- You must only create documentation files if explicitly requested by the user.
