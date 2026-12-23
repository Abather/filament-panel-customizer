<?php

namespace Abather\FilamentPanelCustomizer;

use Abather\FilamentPanelCustomizer\Actions\CustomizePanelAction;
use Abather\FilamentPanelCustomizer\Enums\Setting;
use Abather\FilamentPanelCustomizer\Http\Middleware\SetLocale;
use Filament\Contracts\Plugin;
use Filament\Enums\ThemeMode;
use Filament\Enums\UserMenuPosition;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Tables\Enums\FiltersLayout;
use InvalidArgumentException;
use Locale;

class PanelCustomizerPlugin implements Plugin
{
    public const string ID = 'filament-panel-customizer';

    /** @var array<Setting> */
    protected array $settings;

    /** @var array<string, string> */
    protected array $locales = [];

    /** @var non-empty-list<int|string> */
    protected array $paginationPageOptions;

    /** @var non-empty-list<FiltersLayout> */
    protected array $filtersLayouts;

    /** @var array<string, mixed> */
    protected array $defaults = [];

    protected string $sessionKey;

    protected bool $hasUserMenuItem;

    protected bool $userMenuFollowsNavigation;

    public function __construct()
    {
        /** @var array<string, mixed> $config */
        $config = config(static::ID, []);

        $this->settings = array_values(array_filter(
            Setting::cases(),
            fn (Setting $setting): bool => $config['settings'][$setting->value] ?? true,
        ));

        $this
            ->locales($config['locales'] ?? [])
            ->paginationPageOptions($config['pagination_page_options'] ?? [10, 25, 50, 100])
            ->filtersLayouts($config['filters_layouts'] ?? static::allFiltersLayouts())
            ->defaults($config['defaults'] ?? [])
            ->userMenuItem($config['user_menu_item'] ?? true)
            ->userMenuFollowsNavigation($config['user_menu_follows_navigation'] ?? false)
            ->sessionKey($config['session_key'] ?? 'filament_panel_customizer');
    }

    public static function make(): static
    {
        return app(static::class);
    }

    /** The plugin of the panel being served, or null when there is no panel or it does not use the plugin. */
    public static function current(): ?static
    {
        $panel = Filament::getCurrentPanel();

        if (! $panel?->hasPlugin(static::ID)) {
            return null;
        }

        /** @var static $plugin */
        $plugin = $panel->getPlugin(static::ID);

        return $plugin;
    }

    public function getId(): string
    {
        return static::ID;
    }

    public function register(Panel $panel): void
    {
        if ($this->hasSetting(Setting::Locale)) {
            $panel->middleware([SetLocale::class]);
        }

        if ($this->hasSetting(Setting::NavigationPosition)) {
            $panel->topNavigation(fn (): bool => $this->customizer()->isTopNavigation());
        }

        if ($this->userMenuFollowsNavigation) {
            $panel->userMenu(position: fn (): UserMenuPosition => $this->customizer()->isTopNavigation()
                ? UserMenuPosition::Topbar
                : UserMenuPosition::Sidebar);
        }

        if ($this->hasSetting(Setting::ThemeMode)) {
            $panel->darkMode(
                condition: fn (): bool => $this->customizer()->themeMode() !== ThemeMode::Light,
                isForced: fn (): bool => $this->customizer()->themeMode() === ThemeMode::Dark,
            );
        }

        if ($this->hasUserMenuItem) {
            $panel->userMenuItems([CustomizePanelAction::make()]);
        }
    }

    public function boot(Panel $panel): void {}

    public function customizer(): PanelCustomizer
    {
        return new PanelCustomizer($this);
    }

    /** @param array<Setting> $settings */
    public function only(array $settings): static
    {
        $this->settings = $settings;

        return $this;
    }

    /** @param array<Setting> $settings */
    public function except(array $settings): static
    {
        $this->settings = array_filter(
            $this->settings,
            fn (Setting $setting): bool => ! in_array($setting, $settings, strict: true),
        );

        return $this;
    }

    public function hasSetting(Setting $setting): bool
    {
        return in_array($setting, $this->settings, strict: true);
    }

    /**
     * Accepts a list of codes (`['ar', 'en']`) or codes with labels (`['ar' => 'العربية']`).
     *
     * @param  array<int|string, string>  $locales
     */
    public function locales(array $locales): static
    {
        $this->locales = [];

        foreach ($locales as $code => $label) {
            if (is_int($code)) {
                $code = $label;
                $label = Locale::getDisplayLanguage($code, $code) ?: $code;
            }

            $this->locales[$code] = $label;
        }

        return $this;
    }

    /** @return array<string, string> */
    public function getLocales(): array
    {
        return $this->locales;
    }

    /** @param array<int|string> $options */
    public function paginationPageOptions(array $options): static
    {
        if ($options === []) {
            throw new InvalidArgumentException('At least one pagination page option is required.');
        }

        $this->paginationPageOptions = array_values($options);

        return $this;
    }

    /** @return non-empty-list<int|string> */
    public function getPaginationPageOptions(): array
    {
        return $this->paginationPageOptions;
    }

    /** @param array<FiltersLayout> $layouts */
    public function filtersLayouts(array $layouts): static
    {
        if ($layouts === []) {
            throw new InvalidArgumentException('At least one filters layout is required.');
        }

        $this->filtersLayouts = array_values($layouts);

        return $this;
    }

    /** @return non-empty-list<FiltersLayout> */
    public function getFiltersLayouts(): array
    {
        return $this->filtersLayouts;
    }

    /**
     * What users see until they save their own choices, keyed by the `Setting` value.
     *
     * @param  array<string, mixed>  $defaults
     */
    public function defaults(array $defaults): static
    {
        foreach ($defaults as $key => $value) {
            if (Setting::tryFrom($key) === null) {
                throw new InvalidArgumentException("Unknown panel customizer setting [{$key}].");
            }

            $this->defaults[$key] = PanelCustomizer::normalize($value);
        }

        return $this;
    }

    public function getDefault(Setting $setting): mixed
    {
        return $this->defaults[$setting->value] ?? null;
    }

    /** Panels sharing a session key share the user's choices. */
    public function sessionKey(string $key): static
    {
        $this->sessionKey = $key;

        return $this;
    }

    public function getSessionKey(): string
    {
        return $this->sessionKey;
    }

    public function userMenuItem(bool $condition = true): static
    {
        $this->hasUserMenuItem = $condition;

        return $this;
    }

    /** Shows the user menu in the topbar with top navigation, and in the sidebar otherwise. */
    public function userMenuFollowsNavigation(bool $condition = true): static
    {
        $this->userMenuFollowsNavigation = $condition;

        return $this;
    }

    /**
     * Dropdown comes first, because the first layout is the fallback.
     *
     * @return non-empty-list<FiltersLayout>
     */
    protected static function allFiltersLayouts(): array
    {
        return [
            FiltersLayout::Dropdown,
            ...array_filter(
                FiltersLayout::cases(),
                fn (FiltersLayout $layout): bool => $layout !== FiltersLayout::Dropdown,
            ),
        ];
    }
}
