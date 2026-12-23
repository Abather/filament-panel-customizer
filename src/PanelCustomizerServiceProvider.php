<?php

namespace Abather\FilamentPanelCustomizer;

use Abather\FilamentPanelCustomizer\Enums\Setting;
use Abather\FilamentPanelCustomizer\Http\Middleware\SetLocale;
use Filament\Actions\Action;
use Filament\Support\Enums\SlideOverPosition;
use Filament\Tables\Table;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Session\Middleware\StartSession;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class PanelCustomizerServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('filament-panel-customizer')
            ->hasConfigFile()
            ->hasTranslations();
    }

    public function packageBooted(): void
    {
        $this->configureTables();
        $this->configureActions();

        /** The locale lives in the session, even when `plugin()` is called before `middleware()` on the panel. */
        $this->callAfterResolving(Kernel::class, function (Kernel $kernel): void {
            $kernel->addToMiddlewarePriorityAfter(StartSession::class, SetLocale::class);
        });
    }

    protected function configureTables(): void
    {
        Table::configureUsing(function (Table $table): void {
            $plugin = PanelCustomizerPlugin::current();

            if ($plugin?->hasSetting(Setting::FiltersLayout)) {
                $table->filtersLayout($plugin->customizer()->filtersLayout());
            }

            if ($plugin?->hasSetting(Setting::DefaultPagination)) {
                $table
                    ->paginated($plugin->getPaginationPageOptions())
                    ->defaultPaginationPageOption($plugin->customizer()->defaultPaginationPageOption());
            }
        });
    }

    /** Evaluated lazily, as actions can be created before the current panel is known. */
    protected function configureActions(): void
    {
        Action::configureUsing(function (Action $action): void {
            $action
                ->slideOver(fn (): bool => PanelCustomizerPlugin::current()?->customizer()->modalSlideOver() ?? false)
                ->slideOverPosition(fn (): ?SlideOverPosition => PanelCustomizerPlugin::current()?->customizer()->slideOverPosition());
        });
    }
}
