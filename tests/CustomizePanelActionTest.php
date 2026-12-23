<?php

use Abather\FilamentPanelCustomizer\Actions\CustomizePanelAction;
use Abather\FilamentPanelCustomizer\Enums\NavigationPosition;
use Abather\FilamentPanelCustomizer\Enums\Setting;
use Abather\FilamentPanelCustomizer\Tests\Fixtures\TablePage;
use Livewire\Livewire;

class CustomizablePage extends TablePage
{
    protected function getHeaderActions(): array
    {
        return [CustomizePanelAction::make()];
    }
}

it('is filled with the current settings and stores the new ones', function () {
    $this->choose(['navigation_position' => 'top']);

    Livewire::test(CustomizablePage::class)
        ->mountAction('customizePanel')
        ->assertSchemaStateSet(['navigation_position' => NavigationPosition::Top, 'theme_mode' => 'system'])
        ->fillForm([
            'locale' => 'ar',
            'theme_mode' => 'dark',
            'default_pagination' => 25,
            'filters_layout' => 'Modal',
            'modal_slide_over' => true,
            'slide_over_position' => 'start',
        ])
        ->callMountedAction()
        ->assertHasNoFormErrors()
        ->assertNotified()
        ->assertRedirect();

    expect($this->plugin()->customizer()->all())->toBe([
        'locale' => 'ar',
        'navigation_position' => 'top',
        'theme_mode' => 'dark',
        'default_pagination' => 25,
        'filters_layout' => 'Modal',
        'modal_slide_over' => true,
        'slide_over_position' => 'start',
    ]);
});

it('rejects values that are not offered', function () {
    Livewire::test(CustomizablePage::class)
        ->callAction('customizePanel', ['theme_mode' => 'neon', 'filters_layout' => 'Nope'])
        ->assertHasFormErrors(['theme_mode', 'filters_layout']);

    expect(session('filament_panel_customizer'))->toBeNull();
});

it('asks for the slide-over position only when slide-overs are on', function () {
    Livewire::test(CustomizablePage::class)
        ->mountAction('customizePanel')
        ->assertFormFieldHidden('slide_over_position')
        ->fillForm(['modal_slide_over' => true])
        ->assertFormFieldVisible('slide_over_position');
});

it('shows only the enabled settings', function () {
    $this->plugin()->only([Setting::ThemeMode, Setting::Locale])->locales(['en']);

    Livewire::test(CustomizablePage::class)
        ->mountAction('customizePanel')
        ->assertFormFieldVisible('theme_mode')
        ->assertFormFieldHidden('locale')
        ->assertFormFieldHidden('navigation_position')
        ->assertFormFieldHidden('filters_layout');
});
