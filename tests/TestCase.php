<?php

namespace Abather\FilamentPanelCustomizer\Tests;

use Abather\FilamentPanelCustomizer\PanelCustomizerPlugin;
use Abather\FilamentPanelCustomizer\PanelCustomizerServiceProvider;
use Abather\FilamentPanelCustomizer\Tests\Fixtures\PanelProvider;
use Abather\FilamentPanelCustomizer\Tests\Fixtures\User;
use BladeUI\Heroicons\BladeHeroiconsServiceProvider;
use BladeUI\Icons\BladeIconsServiceProvider;
use Filament\Actions\ActionsServiceProvider;
use Filament\Facades\Filament;
use Filament\FilamentServiceProvider;
use Filament\Forms\FormsServiceProvider;
use Filament\Infolists\InfolistsServiceProvider;
use Filament\Notifications\NotificationsServiceProvider;
use Filament\Schemas\SchemasServiceProvider;
use Filament\Support\SupportServiceProvider;
use Filament\Tables\TablesServiceProvider;
use Filament\Widgets\WidgetsServiceProvider;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->actingAs(new User(['id' => 1, 'name' => 'Test', 'email' => 'test@example.com']));
        Filament::setCurrentPanel('customized');
    }

    protected function getPackageProviders($app): array
    {
        return [
            BladeHeroiconsServiceProvider::class,
            BladeIconsServiceProvider::class,
            SupportServiceProvider::class,
            ActionsServiceProvider::class,
            FormsServiceProvider::class,
            InfolistsServiceProvider::class,
            NotificationsServiceProvider::class,
            SchemasServiceProvider::class,
            TablesServiceProvider::class,
            WidgetsServiceProvider::class,
            FilamentServiceProvider::class,
            LivewireServiceProvider::class,
            PanelCustomizerServiceProvider::class,
            PanelProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        $app['config']->set('app.locale', 'en');
    }

    protected function plugin(): PanelCustomizerPlugin
    {
        return PanelCustomizerPlugin::current();
    }

    /** @param array<string, mixed> $settings */
    protected function choose(array $settings): void
    {
        $this->plugin()->customizer()->store($settings);
    }
}
