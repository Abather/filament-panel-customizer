<?php

use Abather\FilamentPanelCustomizer\Enums\NavigationPosition;
use Abather\FilamentPanelCustomizer\Enums\Setting;
use Abather\FilamentPanelCustomizer\PanelCustomizerPlugin;
use Filament\Enums\ThemeMode;
use Filament\Support\Enums\SlideOverPosition;
use Filament\Tables\Enums\FiltersLayout;

it('starts with the Filament defaults', function () {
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

it('uses the configured defaults until the user chooses', function () {
    $plugin = PanelCustomizerPlugin::make()
        ->locales(['ar', 'en'])
        ->paginationPageOptions([12, 73, 313])
        ->defaults([
            'locale' => 'ar',
            'navigation_position' => NavigationPosition::Top,
            'theme_mode' => ThemeMode::Dark,
            'default_pagination' => 73,
            'filters_layout' => FiltersLayout::AboveContentCollapsible,
            'modal_slide_over' => true,
            'slide_over_position' => SlideOverPosition::Start,
        ]);

    expect($plugin->customizer()->all())->toBe([
        'locale' => 'ar',
        'navigation_position' => 'top',
        'theme_mode' => 'dark',
        'default_pagination' => 73,
        'filters_layout' => 'AboveContentCollapsible',
        'modal_slide_over' => true,
        'slide_over_position' => 'start',
    ]);

    $plugin->customizer()->store(['modal_slide_over' => false, 'default_pagination' => '12']);

    expect($plugin->customizer())
        ->modalSlideOver()->toBeFalse()
        ->defaultPaginationPageOption()->toBe(12)
        ->themeMode()->toBe(ThemeMode::Dark);
});

it('falls back when the session holds invalid values', function (mixed $session) {
    session()->put('filament_panel_customizer', $session);

    $plugin = PanelCustomizerPlugin::make()->locales(['ar', 'en']);

    expect($plugin->customizer())
        ->locale()->toBeNull()
        ->navigationPosition()->toBe(NavigationPosition::Sidebar)
        ->themeMode()->toBe(ThemeMode::System)
        ->defaultPaginationPageOption()->toBe(10)
        ->filtersLayout()->toBe(FiltersLayout::Dropdown)
        ->modalSlideOver()->toBeFalse()
        ->slideOverPosition()->toBe(SlideOverPosition::End);
})->with([
    'not an array' => ['nonsense'],
    'unknown options' => [array_fill_keys(array_column(Setting::cases(), 'value'), 'nonsense')],
    'wrong types' => [array_fill_keys(array_column(Setting::cases(), 'value'), ['nested'])],
]);

it('keeps stored settings that are not saved again', function () {
    $customizer = PanelCustomizerPlugin::make()->customizer();

    $customizer->store(['modal_slide_over' => true, 'slide_over_position' => 'start', 'unknown' => 'x']);
    $customizer->store(['modal_slide_over' => false]);

    expect(session('filament_panel_customizer'))
        ->toBe(['modal_slide_over' => false, 'slide_over_position' => 'start']);
});

it('resets to the defaults', function () {
    $customizer = PanelCustomizerPlugin::make()->customizer();
    $customizer->store(['navigation_position' => 'top']);
    $customizer->reset();

    expect($customizer->isTopNavigation())->toBeFalse();
});

it('ignores stored values of disabled settings', function () {
    $plugin = PanelCustomizerPlugin::make()->except([Setting::ThemeMode]);
    $plugin->customizer()->store(['theme_mode' => 'dark', 'navigation_position' => 'top']);

    expect($plugin->customizer())
        ->themeMode()->toBe(ThemeMode::System)
        ->isTopNavigation()->toBeTrue();
});

it('accepts locale codes and labels', function () {
    expect(PanelCustomizerPlugin::make()->locales(['ar', 'en' => 'British'])->getLocales())
        ->toBe(['ar' => 'العربية', 'en' => 'British']);
});

it('rejects invalid configuration', function (Closure $configure) {
    $configure(PanelCustomizerPlugin::make());
})->with([
    'unknown default' => [fn ($plugin) => $plugin->defaults(['colour' => 'red'])],
    'no pagination options' => [fn ($plugin) => $plugin->paginationPageOptions([])],
    'no filters layouts' => [fn ($plugin) => $plugin->filtersLayouts([])],
])->throws(InvalidArgumentException::class);

it('stores enums as plain values', function () {
    PanelCustomizerPlugin::make()->customizer()->store([
        'navigation_position' => NavigationPosition::Top,
        'filters_layout' => FiltersLayout::Modal,
    ]);

    expect(session('filament_panel_customizer'))
        ->toBe(['navigation_position' => 'top', 'filters_layout' => 'Modal']);
});
