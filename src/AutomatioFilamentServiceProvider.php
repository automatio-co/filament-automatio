<?php

namespace Automatio\Filament;

use Automatio\Filament\Listeners\SaveAnswer;
use Automatio\Laravel\Events\TaskFinished;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AutomatioFilamentServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'automatio-filament');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'automatio-filament');
        $this->publishes([__DIR__.'/../resources/lang' => $this->app->langPath('vendor/automatio-filament')], 'automatio-filament-translations');

        FilamentAsset::register([
            Css::make('desk', __DIR__.'/../resources/dist/desk.css'),
            Css::make('theme', __DIR__.'/../resources/dist/theme.css'),
            Js::make('desk', __DIR__.'/../resources/dist/desk.js'),
            Js::make('section', __DIR__.'/../resources/dist/section.js'),
        ], 'automatio/filament-automatio');

        Event::listen(TaskFinished::class, SaveAnswer::class);
    }
}
