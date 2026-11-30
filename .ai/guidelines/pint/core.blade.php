@php
/** @var \Laravel\Boost\Install\GuidelineAssist $assist */
@endphp
# Laravel Pint Code Formatter

- If you have modified any PHP files, run `{{ $assist->binCommand('pint') }} --dirty --format agent` before finalizing changes.
- Never run Pint on the whole project: it reformats files outside the change. Where `--dirty` sees no git checkout (a worktree mounted into the Sail image), pass the changed file paths instead.
