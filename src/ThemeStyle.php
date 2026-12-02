<?php

namespace PhpArch\FilamentTheme;

enum ThemeStyle: string
{
    /** Orange rules, plus orange headings, labels and table headers. */
    case Full = 'full';

    /** Orange rules and buttons only; headings and labels keep Filament's grays. */
    case Light = 'light';
}
