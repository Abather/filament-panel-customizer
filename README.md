# Filament Panel Customizer

![Filament Panel Customizer](https://raw.githubusercontent.com/Abather/filament-panel-customizer/main/art/filament-panel-customizer-banner.jpg)

[![Latest version on Packagist](https://img.shields.io/packagist/v/abather/filament-panel-customizer.svg?style=flat-square)](https://packagist.org/packages/abather/filament-panel-customizer)
[![Total downloads](https://img.shields.io/packagist/dt/abather/filament-panel-customizer.svg?style=flat-square)](https://packagist.org/packages/abather/filament-panel-customizer)
[![Supported Filament versions](https://img.shields.io/badge/filament-4.12%2B%20%7C%205.7%2B-f59e0b.svg?style=flat-square)](https://filamentphp.com/plugins/abather-panel-customizer)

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

Publish the config file to set the defaults and options for all your panels:

```bash
php artisan vendor:publish --tag=filament-panel-customizer-config
```

| Key | What it controls | Default |
| --- | --- | --- |
| `settings` | Which settings users can change | all |
| `defaults` | What users see until they save their own choices | Filament's own look |
| `locales` | Languages to choose from | none |
| `pagination_page_options` | Records per page options | `[10, 25, 50, 100]` |
| `filters_layouts` | Filters layouts to choose from | all |
| `user_menu_item` | Add the settings button to the user menu | `true` |
| `user_menu_follows_navigation` | User menu in the topbar with top navigation, in the sidebar otherwise | `false` |
| `session_key` | Where choices are stored in the session | `filament_panel_customizer` |

### Per panel

Every option can also be set on the plugin, which overrides the config file for that panel:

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
    ->except([Setting::ThemeMode]) // or ->only([...])
    ->userMenuFollowsNavigation()
    ->sessionKey('admin_customizer')
```

`defaults()` only replaces the keys you pass, and `except()` removes settings from those enabled in the config file.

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

## Security

Please report vulnerabilities privately, as described in [SECURITY.md](SECURITY.md).

## License

MIT. See [LICENSE.md](LICENSE.md).
