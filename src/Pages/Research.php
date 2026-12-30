<?php

namespace Automatio\Filament\Pages;

use Automatio\Filament\AutomatioPlugin;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class Research extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMagnifyingGlass;

    protected static ?string $slug = 'automatio-research';

    protected string $view = 'automatio-filament::research';

    public static function canAccess(): bool
    {
        return AutomatioPlugin::get()->isAuthorized();
    }

    public static function getNavigationLabel(): string
    {
        return __('automatio-filament::research.title');
    }

    public static function getNavigationGroup(): ?string
    {
        return AutomatioPlugin::get()->getNavigationGroup();
    }

    public static function getNavigationSort(): ?int
    {
        return AutomatioPlugin::get()->getNavigationSort();
    }

    public function getTitle(): string|Htmlable
    {
        return __('automatio-filament::research.title');
    }

    public function getSubheading(): string|Htmlable|null
    {
        return __('automatio-filament::research.intro');
    }

    /** @return array<string, mixed> */
    protected function getViewData(): array
    {
        return [
            'url' => Filament::getCurrentOrDefaultPanel()->route('automatio.desk', Filament::getTenant() ? ['tenant' => Filament::getTenant()] : []),
            'hasKey' => filled(config('automatio.key')),
            'hasDraft' => AutomatioPlugin::get()->getSaveDraft() !== null,
            'labels' => __('automatio-filament::research.panel'),
        ];
    }
}
