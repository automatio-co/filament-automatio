<?php

namespace Automatio\Filament;

use Automatio\Filament\Http\DeskController;
use Automatio\Filament\Pages\Research;
use Closure;
use Filament\Contracts\Plugin;
use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Support\Facades\Route;

class AutomatioPlugin implements Plugin
{
    private bool|Closure $authorize = true;

    private ?Closure $saveDraft = null;

    private ?string $navigationGroup = null;

    private ?int $navigationSort = null;

    public static function make(): static
    {
        return app(static::class);
    }

    /** The plugin of the panel that is in use. */
    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = Filament::getCurrentOrDefaultPanel()->getPlugin('automatio');

        return $plugin;
    }

    public function getId(): string
    {
        return 'automatio';
    }

    /** Who may use the page and spend credits. Without it, everybody who can open the panel. */
    public function authorize(bool|Closure $condition): static
    {
        $this->authorize = $condition;

        return $this;
    }

    /**
     * Shows the button "Save as draft". The closure gets the title, safe HTML and Markdown, and returns the
     * address where the draft is edited, or null.
     *
     * @param  Closure(string, string, string): ?string  $save
     */
    public function saveDraftUsing(Closure $save): static
    {
        $this->saveDraft = $save;

        return $this;
    }

    public function navigationGroup(?string $group): static
    {
        $this->navigationGroup = $group;

        return $this;
    }

    public function navigationSort(?int $sort): static
    {
        $this->navigationSort = $sort;

        return $this;
    }

    public function isAuthorized(): bool
    {
        return Filament::auth()->check() && (bool) value($this->authorize, Filament::auth()->user());
    }

    public function getSaveDraft(): ?Closure
    {
        return $this->saveDraft;
    }

    public function getNavigationGroup(): ?string
    {
        return $this->navigationGroup;
    }

    public function getNavigationSort(): ?int
    {
        return $this->navigationSort;
    }

    public function register(Panel $panel): void
    {
        $panel
            ->pages([Research::class])
            ->authenticatedRoutes(fn () => Route::post('automatio/desk', DeskController::class)->name('automatio.desk'));
    }

    public function boot(Panel $panel): void
    {
    }
}
