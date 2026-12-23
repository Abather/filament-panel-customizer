# Filament Panel Customizer

![Filament Panel Customizer](https://raw.githubusercontent.com/Abather/filament-panel-customizer/main/art/filament-panel-customizer-banner.jpg)

Let users customize their own Filament panel from the user menu. Their choices are stored in the session.

| Setting | What users choose |
| --- | --- |
| `locale` | Panel language |
| `navigation_position` | Sidebar or top navigation |
| `theme_mode` | Light, dark or system theme |
| `default_pagination` | Records per page in tables |
| `filters_layout` | Where table filters appear |
| `modal_slide_over` | Open actions as modals or slide-overs |
| `slide_over_position` | Slide-over at the start or end of the screen |

Requires PHP 8.3+ and Filament 4.12+ or 5.7+. Translated into English and Arabic.

## Installation

```bash
composer require abather/filament-panel-customizer
```

Register the plugin on every panel that should be customizable:

```php
use Abather\FilamentPanelCustomizer\PanelCustomizerPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugin(PanelCustomizerPlugin::make()->locales(['ar', 'en']));
}
```

Nothing changes visually until a user saves a choice, except that tables offer 10, 25, 50 and 100 records per page.
The language field only appears when you configure at least two locales.

## Configuration

```php
use Abather\FilamentPanelCustomizer\Enums\NavigationPosition;
use Abather\FilamentPanelCustomizer\Enums\Setting;
use Filament\Tables\Enums\FiltersLayout;

PanelCustomizerPlugin::make()
    ->locales(['ar' => 'العربية', 'en' => 'English'])
    ->paginationPageOptions([12, 73, 313])
    ->filtersLayouts([FiltersLayout::Dropdown, FiltersLayout::AboveContentCollapsible])
    ->defaults([
        'navigation_position' => NavigationPosition::Top,
        'filters_layout' => FiltersLayout::AboveContentCollapsible,
        'modal_slide_over' => true,
    ])
    ->except([Setting::ThemeMode])   // or ->only([...])
    ->userMenuFollowsNavigation()    // user menu in the sidebar, or in the topbar with top navigation
    ->sessionKey('admin_customizer') // panels share choices unless their keys differ
```

A setting that is not enabled is hidden from the form, and the plugin leaves that part of your panel alone.

To place the button somewhere else, call `->userMenuItem(false)` and add `CustomizePanelAction::make()` to any page.

## Reading the settings

```php
$customizer = PanelCustomizerPlugin::current()?->customizer();

$customizer?->isTopNavigation();
$customizer?->locale();
$customizer?->reset();
```

`current()` returns `null` outside a panel that uses the plugin.

## Good to know

- Choices last as long as the session. Logging out of Filament clears them.
- Code that runs later wins over the user's choice: `->filtersLayout()` on a table, `->slideOver()` on an action,
  `Table::configureUsing()` in your `AppServiceProvider`, or `->topNavigation()` after `->plugin()` on the panel.
- The slide-over choice applies to every action modal, including confirmations.

## Translations

```bash
php artisan vendor:publish --tag=filament-panel-customizer-translations
```

## Testing

```bash
composer test
```

## License

MIT. See [LICENSE.md](LICENSE.md).
