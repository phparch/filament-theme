<?php

namespace PhpArch\FilamentTheme;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Assets\Css;
use Filament\Support\Colors\Color;

class PhpArchitectTheme implements Plugin
{
    public const PACKAGE = 'phparch/filament-theme';

    /**
     * The PHP Architect orange; 500 is the brand colour.
     *
     * @var array<int, string>
     */
    public const PRIMARY = [
        50 => '#fef6f1',
        100 => '#fde9dd',
        200 => '#fbd0bb',
        300 => '#f8ad8e',
        400 => '#f27f5e',
        500 => '#f06023',
        600 => '#e14c1a',
        700 => '#bc3916',
        800 => '#962e18',
        900 => '#7a2617',
        950 => '#42100b',
    ];

    protected ThemeStyle $style = ThemeStyle::Full;

    protected bool $hasColors = true;

    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'phparch-theme';
    }

    public function style(ThemeStyle $style): static
    {
        $this->style = $style;

        return $this;
    }

    public function full(): static
    {
        return $this->style(ThemeStyle::Full);
    }

    public function light(): static
    {
        return $this->style(ThemeStyle::Light);
    }

    public function getStyle(): ThemeStyle
    {
        return $this->style;
    }

    /**
     * Keep the panel's own primary and gray colours.
     */
    public function withoutColors(): static
    {
        $this->hasColors = false;

        return $this;
    }

    public function hasColors(): bool
    {
        return $this->hasColors;
    }

    public function register(Panel $panel): void
    {
        if ($this->hasColors) {
            $panel->colors([
                'primary' => self::PRIMARY,
                'gray' => Color::Neutral,
            ]);
        }

        $panel->assets($this->getStylesheets(), self::PACKAGE);
    }

    public function boot(Panel $panel): void {}

    /**
     * @return array<Css>
     */
    public function getStylesheets(): array
    {
        $stylesheets = [
            Css::make('phparch-theme', self::stylesheetPath('phparch-theme.css')),
        ];

        if ($this->style === ThemeStyle::Full) {
            $stylesheets[] = Css::make('phparch-theme-full', self::stylesheetPath('phparch-theme-full.css'));
        }

        return $stylesheets;
    }

    public static function stylesheetPath(string $file): string
    {
        return dirname(__DIR__)."/resources/css/{$file}";
    }
}
