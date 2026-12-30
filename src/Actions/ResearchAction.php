<?php

namespace Automatio\Filament\Actions;

use Automatio\Client;
use Automatio\Desk;
use Automatio\Laravel\Automatio;
use Closure;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;

/**
 * Asks the agent about a record. The answer is saved into a field of the record when the task ends, so it
 * needs a queue worker.
 *
 *     ResearchAction::make()
 *         ->question(fn (Company $record) => "What does {$record->name} make, and who buys it?")
 *         ->saveInto('research')
 */
class ResearchAction extends Action
{
    private string|Closure|null $question = null;

    private string|Closure|null $field = null;

    private bool $html = false;

    public static function getDefaultName(): ?string
    {
        return 'automatio-research';
    }

    /** The question in the form. The person can change it before it is sent. */
    public function question(string|Closure|null $question): static
    {
        $this->question = $question;

        return $this;
    }

    /** The field of the record that gets the answer, as Markdown or as safe HTML. */
    public function saveInto(string|Closure $field, bool $html = false): static
    {
        $this->field = $field;
        $this->html = $html;

        return $this;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label(__('automatio-filament::research.title'))
            ->icon(Heroicon::OutlinedMagnifyingGlass)
            ->modalDescription(__('automatio-filament::research.action_hint'))
            ->modalSubmitActionLabel(__('automatio-filament::research.panel.start'))
            ->fillForm(fn (): array => ['question' => $this->evaluate($this->question)])
            ->schema([
                Textarea::make('question')
                    ->label(__('automatio-filament::research.question'))
                    ->required()
                    ->rows(5)
                    ->maxLength(Desk::MAX_TEXT),
            ])
            ->action(function (array $data, Model $record, Automatio $automatio): void {
                $automatio->dispatch(Desk::goal('research', $data['question']), [
                    'automatio-filament' => [
                        'model' => $record->getMorphClass(),
                        'id' => $record->getKey(),
                        'field' => $this->evaluate($this->field) ?? throw new \LogicException('Name the field for the answer with saveInto().'),
                        'html' => $this->html,
                        'user' => Filament::auth()->user()?->getMorphClass(),
                        'user_id' => Filament::auth()->id(),
                    ],
                ], Client::newIdempotencyKey());

                Notification::make()->success()->title(__('automatio-filament::research.started'))->send();
            });
    }
}
