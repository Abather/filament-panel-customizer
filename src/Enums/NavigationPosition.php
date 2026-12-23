<?php

namespace Abather\FilamentPanelCustomizer\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

enum NavigationPosition: string implements HasIcon, HasLabel
{
    case Sidebar = 'sidebar';
    case Top = 'top';

    public function getLabel(): string
    {
        return match ($this) {
            self::Sidebar => __('filament-panel-customizer::customizer.options.navigation_position.sidebar'),
            self::Top => __('filament-panel-customizer::customizer.options.navigation_position.top'),
        };
    }

    public function getIcon(): string|BackedEnum|Htmlable|null
    {
        return match ($this) {
            self::Sidebar => Heroicon::Bars3BottomLeft,
            self::Top => Heroicon::Bars3,
        };
    }
}
