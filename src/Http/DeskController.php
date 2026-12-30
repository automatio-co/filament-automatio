<?php

namespace Automatio\Filament\Http;

use Automatio\Client;
use Automatio\Desk;
use Automatio\Filament\AutomatioPlugin;
use Filament\Facades\Filament;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Answers the research page. The browser asks again every few seconds, no request waits for a task.
 * Filament has checked the sign-in and Laravel the CSRF token before this runs.
 */
class DeskController
{
    public function __invoke(Request $request): JsonResponse
    {
        $plugin = AutomatioPlugin::get();
        abort_unless($plugin->isAuthorized(), 403);
        if (blank(config('automatio.key'))) {
            return new JsonResponse(['ok' => false, 'again' => false, 'message' => __('automatio-filament::research.no_key')]);
        }

        $save = $plugin->getSaveDraft();
        $desk = new Desk(
            app(Client::class),
            (string) config('app.key'),
            Filament::getCurrentOrDefaultPanel()->getId().'|'.Filament::auth()->id(),
            $save === null ? null : fn (string $title, string $html, string $markdown): array => [
                'url' => (string) $save($title, $html, $markdown),
                'message' => __('automatio-filament::research.saved'),
            ],
        );

        return new JsonResponse($desk->handle($request->only(['do', 'kind', 'text', 'intent', 'ref'])));
    }
}
