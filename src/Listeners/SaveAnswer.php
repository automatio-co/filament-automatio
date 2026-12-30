<?php

namespace Automatio\Filament\Listeners;

use Automatio\Laravel\Events\TaskFinished;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Schema;

/**
 * Puts the answer of a ResearchAction into the record.
 */
class SaveAnswer
{
    public function handle(TaskFinished $event): void
    {
        $context = $event->context['automatio-filament'] ?? null;
        if (! is_array($context)) {
            return;
        }
        $record = self::find($context['model'], $context['id']);
        $done = $event->task->isCompleted() && filled($event->task->result);
        if ($record !== null && $done) {
            $record->setAttribute($context['field'], $context['html'] ? $event->html() : $event->task->result);
            $record->save();
        }

        $user = self::find($context['user'], $context['user_id']);
        if ($user === null || ! method_exists($user, 'notify') || ! Schema::connection($user->getConnectionName())->hasTable('notifications')) {
            return;
        }
        $notification = Notification::make()->title(__($done ? 'automatio-filament::research.finished' : 'automatio-filament::research.failed'));
        ($done ? $notification->success() : $notification->danger())->sendToDatabase($user);
    }

    private static function find(?string $type, int|string|null $id): ?Model
    {
        if ($type === null || $id === null) {
            return null;
        }
        $class = Relation::getMorphedModel($type) ?? $type;

        return is_a($class, Model::class, true) ? $class::query()->find($id) : null;
    }
}
