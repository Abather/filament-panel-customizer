<?php

namespace Abather\FilamentPanelCustomizer;

use Abather\FilamentPanelCustomizer\Enums\NavigationPosition;
use Abather\FilamentPanelCustomizer\Enums\Setting;
use BackedEnum;
use Filament\Enums\ThemeMode;
use Filament\Support\Enums\SlideOverPosition;
use Filament\Tables\Enums\FiltersLayout;

/**
 * Reads and writes the current user's choices. Stored values are never trusted:
 * anything that is not a valid option falls back to the plugin's default.
 */
class PanelCustomizer
{
    public function __construct(protected PanelCustomizerPlugin $plugin) {}

    public function navigationPosition(): NavigationPosition
    {
        return $this->resolve(
            Setting::NavigationPosition,
            fn (mixed $value): ?NavigationPosition => is_string($value) ? NavigationPosition::tryFrom($value) : null,
        ) ?? NavigationPosition::Sidebar;
    }

    public function isTopNavigation(): bool
    {
        return $this->navigationPosition() === NavigationPosition::Top;
    }

    public function themeMode(): ThemeMode
    {
        return $this->resolve(
            Setting::ThemeMode,
            fn (mixed $value): ?ThemeMode => is_string($value) ? ThemeMode::tryFrom($value) : null,
        ) ?? ThemeMode::System;
    }

    public function filtersLayout(): FiltersLayout
    {
        return $this->resolve(
            Setting::FiltersLayout,
            fn (mixed $value): ?FiltersLayout => collect($this->plugin->getFiltersLayouts())
                ->first(fn (FiltersLayout $layout): bool => $layout->name === $value),
        ) ?? $this->plugin->getFiltersLayouts()[0];
    }

    public function defaultPaginationPageOption(): int|string
    {
        return $this->resolve(
            Setting::DefaultPagination,
            fn (mixed $value): int|string|null => is_scalar($value)
                ? collect($this->plugin->getPaginationPageOptions())
                    ->first(fn (int|string $option): bool => (string) $option === (string) $value)
                : null,
        ) ?? $this->plugin->getPaginationPageOptions()[0];
    }

    public function modalSlideOver(): bool
    {
        return $this->resolve(
            Setting::ModalSlideOver,
            fn (mixed $value): ?bool => is_bool($value) ? $value : null,
        ) ?? false;
    }

    public function slideOverPosition(): SlideOverPosition
    {
        return $this->resolve(
            Setting::SlideOverPosition,
            fn (mixed $value): ?SlideOverPosition => is_string($value) ? SlideOverPosition::tryFrom($value) : null,
        ) ?? SlideOverPosition::End;
    }

    /** Null when neither the user nor the plugin chose a locale, so the application's own locale applies. */
    public function locale(): ?string
    {
        return $this->resolve(
            Setting::Locale,
            fn (mixed $value): ?string => is_string($value) && array_key_exists($value, $this->plugin->getLocales())
                ? $value
                : null,
        );
    }

    /** @return array<string, bool|int|string> */
    public function all(): array
    {
        return [
            Setting::Locale->value => $this->locale() ?? app()->getLocale(),
            Setting::NavigationPosition->value => $this->navigationPosition()->value,
            Setting::ThemeMode->value => $this->themeMode()->value,
            Setting::DefaultPagination->value => $this->defaultPaginationPageOption(),
            Setting::FiltersLayout->value => $this->filtersLayout()->name,
            Setting::ModalSlideOver->value => $this->modalSlideOver(),
            Setting::SlideOverPosition->value => $this->slideOverPosition()->value,
        ];
    }

    /**
     * Settings missing from the array keep their stored value.
     *
     * @param  array<string, mixed>  $settings
     */
    public function store(array $settings): void
    {
        $settings = array_intersect_key(
            $settings,
            array_flip(array_column(Setting::cases(), 'value')),
        );

        if (isset($settings[Setting::ModalSlideOver->value])) {
            $settings[Setting::ModalSlideOver->value] = (bool) $settings[Setting::ModalSlideOver->value];
        }

        session()->put($this->plugin->getSessionKey(), [
            ...$this->stored(),
            ...array_map(static::normalize(...), $settings),
        ]);
    }

    public function reset(): void
    {
        session()->forget($this->plugin->getSessionKey());
    }

    /**
     * Enums become plain values, so they survive every session serialization. Filters layouts are identified
     * by name, everything else by its backing value.
     */
    public static function normalize(mixed $value): mixed
    {
        return match (true) {
            $value instanceof FiltersLayout => $value->name,
            $value instanceof BackedEnum => $value->value,
            default => $value,
        };
    }

    /**
     * @template TValue
     *
     * @param  callable(mixed): ?TValue  $parse
     * @return ?TValue
     */
    protected function resolve(Setting $setting, callable $parse): mixed
    {
        $stored = $this->plugin->hasSetting($setting) ? ($this->stored()[$setting->value] ?? null) : null;

        return $parse($stored) ?? $parse($this->plugin->getDefault($setting));
    }

    /** @return array<string, mixed> */
    protected function stored(): array
    {
        $settings = session()->get($this->plugin->getSessionKey());

        return is_array($settings) ? $settings : [];
    }
}
