<?php

use PhpArch\FilamentTheme\PhpArchitectTheme;

dataset('stylesheets', ['phparch-theme.css', 'phparch-theme-full.css']);

it('only targets classes the installed Filament version has', function (string $file): void {
    $filamentCss = file_get_contents(dirname(__DIR__).'/vendor/filament/filament/dist/theme.css');

    preg_match_all('/\.(fi-[a-z0-9-]+)/', file_get_contents(PhpArchitectTheme::stylesheetPath($file)), $matches);

    $missing = array_values(array_filter(
        array_unique($matches[1]),
        fn (string $class): bool => preg_match('/\.'.preg_quote($class, '/').'(?![a-z0-9-])/', $filamentCss) !== 1,
    ));

    expect($missing)->toBe([]);
})->with('stylesheets');

it('uses accessible orange shades for text', function (string $file): void {
    $css = file_get_contents(PhpArchitectTheme::stylesheetPath($file));

    preg_match_all('/([^{}]+)\{([^{}]*)\}/', $css, $rules, PREG_SET_ORDER);

    expect($rules)->not->toBeEmpty();

    foreach ($rules as [, $selector, $body]) {
        preg_match_all('/(?<![\w-])color:\s*var\(--primary-(\d+)\)/', $body, $colors);

        foreach ($colors[1] as $shade) {
            $expected = str_contains($selector, '.dark') ? '400' : '700';

            expect($shade)->toBe($expected, trim($selector).' uses primary-'.$shade.' for text');
        }
    }
})->with('stylesheets');

it('gives solid primary buttons white text on primary-700', function (): void {
    expect(file_get_contents(PhpArchitectTheme::stylesheetPath('phparch-theme.css')))
        ->toContain('--bg: var(--primary-700);')
        ->toContain('--text: #fff;');
});
