<?php

// The passkey package translates its messages by the English source string, so
// a reworded string in a new version would silently show in English.
test('every translatable passkey server message has a Polish line', function () {
    $root = dirname(__DIR__, 2);
    $sources = new RegexIterator(
        new RecursiveIteratorIterator(new RecursiveDirectoryIterator("{$root}/vendor/laravel/passkeys/src")),
        '/\.php$/',
    );

    $messages = [];

    foreach ($sources as $file) {
        // Most messages reach __() through InvalidPasskeyException::make().
        preg_match_all(
            "/(?:__|InvalidPasskeyException::make)\('((?:[^'\\\\]|\\\\.)*)'/",
            (string) file_get_contents($file->getPathname()),
            $matches,
        );
        $messages = [...$messages, ...$matches[1]];
    }

    $messages = array_values(array_unique($messages));
    $polish = json_decode((string) file_get_contents("{$root}/lang/pl.json"), true, flags: JSON_THROW_ON_ERROR);

    expect($messages)->toHaveCount(8)
        ->and(array_values(array_diff($messages, array_keys($polish))))->toBe([]);
});
