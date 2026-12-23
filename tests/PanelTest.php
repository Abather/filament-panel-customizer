<?php

use Abather\FilamentPanelCustomizer\Enums\Setting;
use Abather\FilamentPanelCustomizer\PanelCustomizerPlugin;
use Abather\FilamentPanelCustomizer\Tests\Fixtures\TablePage;
use Filament\Actions\Action;
use Filament\Enums\UserMenuPosition;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Support\Enums\SlideOverPosition;
use Filament\Tables\Enums\FiltersLayout;
use Livewire\Livewire;

it('renders the page with the settings item in the user menu', function () {
    $this->get('/customized/table')->assertOk()->assertSee('System Configuration');
    $this->get('/plain/table')->assertOk()->assertDontSee('System Configuration');
});

it('renders the panel in the chosen locale, including the menu item', function () {
    $this->withSession(['filament_panel_customizer' => ['locale' => 'ar']])
        ->get('/customized/table')
        ->assertOk()
        ->assertSee('dir="rtl"', escape: false)
        ->assertSee('إعدادات النظام');
});

it('leaves the application locale alone until the user chooses one', function () {
    app()->setLocale('ar');

    $this->get('/customized/table')->assertSee('dir="rtl"', escape: false);
});

it('applies the navigation position', function () {
    expect(Filament::getPanel('customized')->hasTopNavigation())->toBeFalse();

    $this->choose(['navigation_position' => 'top']);

    expect(Filament::getPanel('customized')->hasTopNavigation())->toBeTrue()
        ->and(Filament::getPanel('plain')->hasTopNavigation())->toBeFalse();
});

it('applies the theme mode', function (string $mode, bool $hasDarkMode, bool $isForced) {
    $this->choose(['theme_mode' => $mode]);

    expect(Filament::getPanel('customized'))
        ->hasDarkMode()->toBe($hasDarkMode)
        ->hasDarkModeForced()->toBe($isForced);
})->with([
    ['light', false, false],
    ['dark', true, true],
    ['system', true, false],
]);

it('can move the user menu along with the navigation', function () {
    $plugin = PanelCustomizerPlugin::make()->userMenuFollowsNavigation();
    $panel = Panel::make()->id('other')->plugin($plugin);

    expect($panel->getUserMenuPosition())->toBe(UserMenuPosition::Sidebar);

    $plugin->customizer()->store(['navigation_position' => 'top']);

    expect($panel->getUserMenuPosition())->toBe(UserMenuPosition::Topbar);
});

it('does not touch the panel for disabled settings', function () {
    $panel = Panel::make()->id('other')->topNavigation()->darkMode(false)
        ->plugin(PanelCustomizerPlugin::make()->only([Setting::FiltersLayout])->userMenuItem(false));

    expect($panel)
        ->hasTopNavigation()->toBeTrue()
        ->hasDarkMode()->toBeFalse()
        ->getMiddleware()->toBe(['panel:other']);
});

it('applies the table settings only to panels using the plugin', function () {
    $this->choose(['filters_layout' => 'AboveContent', 'default_pagination' => 50]);

    expect(Livewire::test(TablePage::class)->instance()->getTable())
        ->getFiltersLayout()->toBe(FiltersLayout::AboveContent)
        ->getPaginationPageOptions()->toBe([10, 25, 50, 100])
        ->getDefaultPaginationPageOption()->toBe(50);

    Filament::setCurrentPanel('plain');

    expect(Livewire::test(TablePage::class)->instance()->getTable())
        ->getFiltersLayout()->toBe(FiltersLayout::Dropdown)
        ->getPaginationPageOptions()->toBe([5, 10, 25, 50]);
});

it('applies the modal settings only to panels using the plugin', function () {
    $action = Action::make('example');
    $this->choose(['modal_slide_over' => true, 'slide_over_position' => 'start']);

    expect($action)
        ->isModalSlideOver()->toBeTrue()
        ->getModalSlideOverPosition()->toBe(SlideOverPosition::Start)
        ->and(Action::make('explicit')->slideOver(false)->isModalSlideOver())->toBeFalse();

    Filament::setCurrentPanel('plain');

    expect($action)
        ->isModalSlideOver()->toBeFalse()
        ->getModalSlideOverPosition()->toBeNull();
});
