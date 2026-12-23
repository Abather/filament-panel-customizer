<?php

use Abather\FilamentPanelCustomizer\Enums\NavigationPosition;
use Filament\Enums\ThemeMode;
use Filament\Support\Enums\SlideOverPosition;
use Filament\Tables\Enums\FiltersLayout;

/*
 * These values apply to every panel using the plugin. Methods called on the
 * plugin itself, like `->locales()`, override them for that panel.
 */
return [

    /*
     * The settings users can change. A disabled setting is hidden from the
     * form, and the plugin leaves that part of your panel alone.
     */
    'settings' => [
        'locale' => true,
        'navigation_position' => true,
        'theme_mode' => true,
        'default_pagination' => true,
        'filters_layout' => true,
        'modal_slide_over' => true,
        'slide_over_position' => true,
    ],

    /*
     * What users see until they save their own choices. Use `null` for the
     * locale to keep the application's own locale, and for the pagination to
     * use the first of the options below.
     */
    'defaults' => [
        'locale' => null,
        'navigation_position' => NavigationPosition::Sidebar,
        'theme_mode' => ThemeMode::System,
        'default_pagination' => null,
        'filters_layout' => FiltersLayout::Dropdown,
        'modal_slide_over' => false,
        'slide_over_position' => SlideOverPosition::End,
    ],

    /*
     * The languages users can choose from, as codes (`['ar', 'en']`) or codes
     * with labels (`['ar' => 'العربية']`). The field needs at least two.
     */
    'locales' => [],

    /*
     * The numbers of records per page offered in tables.
     */
    'pagination_page_options' => [10, 25, 50, 100],

    /*
     * The filters layouts users can choose from. Use `null` to offer them all.
     */
    'filters_layouts' => null,

    /*
     * Whether to add the settings button to the user menu.
     */
    'user_menu_item' => true,

    /*
     * Whether to show the user menu in the topbar with top navigation, and in
     * the sidebar otherwise.
     */
    'user_menu_follows_navigation' => false,

    /*
     * Where choices are stored in the session. Panels share them unless you
     * give a panel its own key with `->sessionKey()`.
     */
    'session_key' => 'filament_panel_customizer',

];
