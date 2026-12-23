<?php

namespace Abather\FilamentPanelCustomizer\Http\Middleware;

use Abather\FilamentPanelCustomizer\PanelCustomizerPlugin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = PanelCustomizerPlugin::current()?->customizer()->locale();

        if ($locale !== null) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
