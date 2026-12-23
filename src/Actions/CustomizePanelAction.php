<?php

namespace Abather\FilamentPanelCustomizer\Actions;

use Abather\FilamentPanelCustomizer\Enums\NavigationPosition;
use Abather\FilamentPanelCustomizer\Enums\Setting;
use Abather\FilamentPanelCustomizer\PanelCustomizerPlugin;
use Filament\Actions\Action;
use Filament\Enums\ThemeMode;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Enums\SlideOverPosition;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Enums\FiltersLayout;
use Illuminate\Support\Str;
use Livewire\Component;

class CustomizePanelAction extends Action
{
    protected const array FULL_WIDTH_BUTTON_GROUP_ATTRIBUTES = [
        'style' => 'width: 100%; grid-auto-columns: 1fr;',
    ];

    public static function getDefaultName(): ?string
    {
        return 'customizePanel';
    }

    protected function setUp(): void
    {
        parent::setUp();

        /** Closures, because panels create this action before the user's locale is set. */
        $this->label(fn (): string => static::translate('label'));

        $this->modalHeading(fn (): string => static::translate('label'));

        $this->icon(Heroicon::OutlinedCog6Tooth);

        $this->modalWidth(Width::Large);

        $this->visible(fn (): bool => PanelCustomizerPlugin::current() !== null);

        $this->schema(fn (): array => $this->settingFields());

        $this->fillForm(fn (): array => PanelCustomizerPlugin::current()->customizer()->all());

        $this->action(function (array $data, Component $livewire): void {
            PanelCustomizerPlugin::current()->customizer()->store($data);

            Notification::make('panelCustomizationSaved')
                ->title(static::translate('response_messages.saved'))
                ->success()
                ->send();

            $livewire->redirect(url()->previous(), navigate: false);
        });
    }

    /** @return array<Field> */
    protected function settingFields(): array
    {
        $plugin = PanelCustomizerPlugin::current();
        $paginationOptions = $plugin->getPaginationPageOptions();

        return [
            $this->toggleButtons(Setting::Locale)
                ->options($plugin->getLocales())
                ->visible($plugin->hasSetting(Setting::Locale) && count($plugin->getLocales()) > 1),

            $this->toggleButtons(Setting::NavigationPosition)
                ->options(NavigationPosition::class),

            $this->toggleButtons(Setting::ThemeMode)
                ->options(static::themeModeOptions())
                ->icons([
                    ThemeMode::Light->value => Heroicon::Sun,
                    ThemeMode::Dark->value => Heroicon::Moon,
                    ThemeMode::System->value => Heroicon::ComputerDesktop,
                ]),

            $this->toggleButtons(Setting::DefaultPagination)
                ->options(array_combine($paginationOptions, $paginationOptions)),

            Select::make(Setting::FiltersLayout->value)
                ->label(static::translate('fields.filters_layout'))
                ->options(static::filtersLayoutOptions($plugin->getFiltersLayouts()))
                ->visible($plugin->hasSetting(Setting::FiltersLayout))
                ->required(),

            $this->toggleButtons(Setting::ModalSlideOver)
                ->boolean(
                    static::translate('options.modal_slide_over.slide_over'),
                    static::translate('options.modal_slide_over.modal'),
                )
                ->live(),

            $this->toggleButtons(Setting::SlideOverPosition)
                ->options(static::slideOverPositionOptions())
                ->visible(fn (Get $get): bool => $plugin->hasSetting(Setting::SlideOverPosition)
                    && ($plugin->hasSetting(Setting::ModalSlideOver)
                        ? (bool) $get(Setting::ModalSlideOver->value)
                        : $plugin->customizer()->modalSlideOver())),
        ];
    }

    protected function toggleButtons(Setting $setting): ToggleButtons
    {
        return ToggleButtons::make($setting->value)
            ->label(static::translate("fields.{$setting->value}"))
            ->grouped()
            ->extraAttributes(self::FULL_WIDTH_BUTTON_GROUP_ATTRIBUTES)
            ->visible(PanelCustomizerPlugin::current()->hasSetting($setting))
            ->required();
    }

    protected static function translate(string $key): string
    {
        return __("filament-panel-customizer::customizer.{$key}");
    }

    /** @return array<string, string> */
    protected static function themeModeOptions(): array
    {
        return collect([ThemeMode::Light, ThemeMode::Dark, ThemeMode::System])
            ->mapWithKeys(fn (ThemeMode $mode): array => [
                $mode->value => static::translate("options.theme_mode.{$mode->value}"),
            ])
            ->all();
    }

    /**
     * @param  array<FiltersLayout>  $layouts
     * @return array<string, string>
     */
    protected static function filtersLayoutOptions(array $layouts): array
    {
        return collect($layouts)
            ->mapWithKeys(fn (FiltersLayout $layout): array => [
                $layout->name => static::translate('options.filters_layout.'.Str::snake($layout->name)),
            ])
            ->all();
    }

    /** @return array<string, string> */
    protected static function slideOverPositionOptions(): array
    {
        return collect(SlideOverPosition::cases())
            ->mapWithKeys(fn (SlideOverPosition $position): array => [
                $position->value => static::translate("options.slide_over_position.{$position->value}"),
            ])
            ->all();
    }
}
