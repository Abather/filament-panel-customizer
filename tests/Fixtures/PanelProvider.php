<?php

namespace Abather\FilamentPanelCustomizer\Tests\Fixtures;

use Abather\FilamentPanelCustomizer\PanelCustomizerPlugin;
use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class PanelProvider extends ServiceProvider
{
    public function register(): void
    {
        Filament::registerPanel(fn (): Panel => $this->panel('customized')->default());
        Filament::registerPanel(fn (): Panel => $this->panel('plain'));
    }

    protected function panel(string $id): Panel
    {
        $panel = Panel::make()->id($id)->path($id)->pages([TablePage::class]);

        /** Registered before the middleware on purpose: the locale must still be read after the session starts. */
        if ($id === 'customized') {
            $panel->plugin(PanelCustomizerPlugin::make()->locales(['ar', 'en']));
        }

        return $panel
            ->middleware([
                EncryptCookies::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([Authenticate::class], isPersistent: true);
    }
}
