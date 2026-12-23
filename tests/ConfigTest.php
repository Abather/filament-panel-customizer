<?php

use Abather\FilamentPanelCustomizer\Enums\NavigationPosition;
use Abather\FilamentPanelCustomizer\Enums\Setting;
use Abather\FilamentPanelCustomizer\PanelCustomizerPlugin;
use Filament\Enums\ThemeMode;
use Filament\Enums\UserMenuPosition;
use Filament\Panel;
use Filament\Tables\Enums\FiltersLayout;
use Illuminate\Support\ServiceProvider;

function configureCustomizer(array $config): void
{
    foreach ($config as $key => $value) {
        config()->set("filament-panel-customizer.{$key}", $value);
    }
}

it('takes its options and defaults from the config file', function () {
    configureCustomizer([
        'locales' => ['ar', 'en'],
        'pagination_page_options' => [12, 73, 313],
        'filters_layouts' => [FiltersLayout::Modal, FiltersLayout::AboveContent],
        'session_key' => 'custom_key',
        'defaults' => [
            'locale' => 'ar',
            'navigation_position' => NavigationPosition::Top,
            'theme_mode' => 'dark',
            'default_pagination' => 73,
            'filters_layout' => FiltersLayout::AboveContent,
            'modal_slide_over' => true,
        ],
    ]);

    $plugin = PanelCustomizerPlugin::make();

    expect($plugin->customizer()->all())->toBe([
        'locale' => 'ar',
        'navigation_position' => 'top',
        'theme_mode' => 'dark',
        'default_pagination' => 73,
        'filters_layout' => 'AboveContent',
        'modal_slide_over' => true,
        'slide_over_position' => 'end',
    ]);

    $plugin->customizer()->store(['theme_mode' => 'light']);

    expect(session('custom_key'))->toBe(['theme_mode' => 'light'])
        ->and($plugin->customizer()->themeMode())->toBe(ThemeMode::Light);
});

it('lets the plugin override the config file', function () {
    configureCustomizer([
        'locales' => ['ar', 'en'],
        'defaults' => ['theme_mode' => ThemeMode::Dark, 'modal_slide_over' => true],
    ]);

    $plugin = PanelCustomizerPlugin::make()->locales(['fr'])->defaults(['theme_mode' => ThemeMode::Light]);

    expect(array_keys($plugin->getLocales()))->toBe(['fr'])
        ->and($plugin->customizer())
        ->themeMode()->toBe(ThemeMode::Light)
        ->modalSlideOver()->toBeTrue();
});

it('disables settings from the config file', function () {
    configureCustomizer(['settings' => ['theme_mode' => false]]);

    $plugin = PanelCustomizerPlugin::make()->except([Setting::Locale]);

    expect($plugin)
        ->hasSetting(Setting::ThemeMode)->toBeFalse()
        ->hasSetting(Setting::Locale)->toBeFalse()
        ->hasSetting(Setting::NavigationPosition)->toBeTrue()
        ->and(PanelCustomizerPlugin::make()->only([Setting::ThemeMode])->hasSetting(Setting::ThemeMode))->toBeTrue();
});

it('configures the user menu from the config file', function () {
    configureCustomizer(['user_menu_item' => false, 'user_menu_follows_navigation' => true]);

    $panel = Panel::make()->id('other')->plugin(PanelCustomizerPlugin::make());

    expect($panel->getUserMenuPosition())->toBe(UserMenuPosition::Sidebar)
        ->and((fn () => $this->userMenuItemGroups ?? $this->userMenuItems)->call($panel))->toBe([]);
});

it('works when a published config file misses keys', function () {
    config()->set('filament-panel-customizer', []);

    expect(PanelCustomizerPlugin::make()->customizer()->all())->toBe([
        'locale' => 'en',
        'navigation_position' => 'sidebar',
        'theme_mode' => 'system',
        'default_pagination' => 10,
        'filters_layout' => 'Dropdown',
        'modal_slide_over' => false,
        'slide_over_position' => 'end',
    ]);
});

it('can be published and cached', function () {
    $config = config('filament-panel-customizer');

    expect(ServiceProvider::pathsToPublish(null, 'filament-panel-customizer-config'))->toHaveCount(1)
        ->and(eval('return '.var_export($config, true).';'))->toBe($config)
        ->and(array_keys($config['settings']))->toBe(array_column(Setting::cases(), 'value'))
        ->and(array_keys($config['defaults']))->toBe(array_column(Setting::cases(), 'value'));
});
