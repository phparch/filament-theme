<?php

use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Support\Assets\Css;
use Filament\Support\Colors\Color;
use PhpArch\FilamentTheme\PhpArchitectTheme;
use PhpArch\FilamentTheme\ThemeStyle;

/**
 * @return list<string>
 */
function stylesheetIds(PhpArchitectTheme $theme): array
{
    return array_map(fn (Css $css): string => $css->getId(), $theme->getStylesheets());
}

it('uses the full style by default', function (): void {
    $theme = PhpArchitectTheme::make();

    expect($theme->getStyle())->toBe(ThemeStyle::Full)
        ->and(stylesheetIds($theme))->toBe(['phparch-theme', 'phparch-theme-full']);
});

it('loads only the base stylesheet in the light style', function (): void {
    expect(stylesheetIds(PhpArchitectTheme::make()->light()))->toBe(['phparch-theme'])
        ->and(stylesheetIds(PhpArchitectTheme::make()->style(ThemeStyle::Light)->full()))->toBe(['phparch-theme', 'phparch-theme-full']);
});

it('points every stylesheet at a file that exists', function (): void {
    foreach (PhpArchitectTheme::make()->getStylesheets() as $css) {
        expect($css->getPath())->toBeFile();
    }
});

it('sets the PHP Architect orange and neutral grays on the panel', function (): void {
    $colors = Panel::make()->id('test')->plugin(PhpArchitectTheme::make())->getColors();

    expect($colors['primary'][500])->toBe('#f06023')
        ->and($colors['gray'])->toBe(Color::Neutral);
});

it('leaves the panel colours alone without colours', function (): void {
    $colors = Panel::make()->id('test')->plugin(PhpArchitectTheme::make()->withoutColors())->getColors();

    expect($colors)->not->toHaveKey('primary')
        ->and($colors)->not->toHaveKey('gray');
});

it('lets a later colors() call on the panel win', function (): void {
    $colors = Panel::make()
        ->id('test')
        ->plugin(PhpArchitectTheme::make())
        ->colors(['primary' => Color::Blue])
        ->getColors();

    expect($colors['primary'])->toBe(Color::Blue);
});

it('adds the stylesheets to the panel login page', function (): void {
    $this->get(Filament::getPanel('admin')->getLoginUrl())
        ->assertOk()
        ->assertSee('css/phparch/filament-theme/phparch-theme.css', escape: false)
        ->assertSee('css/phparch/filament-theme/phparch-theme-full.css', escape: false);
});
