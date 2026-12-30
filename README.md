# Automatio for Filament

Research on the web inside a Filament panel. The plugin adds:

- **A page "Research"** where people ask the [Automatio](https://automatio.ai) agent. It can research a question, write a draft, check the statements of a text, and read one public page. The answer comes with its sources. One click saves it as a draft in your own model.
- **An action for records.** "What does this company make, and who buys it?" The question is filled from the record, the agent works in the queue, and the answer lands in a field of the record.

It is for back offices where people look things up on the web before they fill in a form. It needs an API key of an Automatio account; each use spends credits of that account. Light and dark mode, English and German.

![The research page](https://raw.githubusercontent.com/automatio-co/filament-automatio/main/docs/panel.png)

## Install

```bash
composer require automatio/filament-automatio
php artisan filament:assets
```

Make an API key at [automatio.ai/integrations](https://automatio.ai/integrations?tab=api-keys), switch on agent runs for it and give it a credit limit. New accounts start with 1,000 free credits, without a card. Add it to `.env`:

```
AUTOMATIO_API_KEY=aut_...
```

Tested in a browser with Filament 5 on Laravel 13 and PHP 8.4, and Filament 4 on Laravel 12 and PHP 8.3.

## The page

```php
use Automatio\Filament\AutomatioPlugin;

$panel->plugin(
    AutomatioPlugin::make()
        ->authorize(fn (User $user): bool => $user->can('research'))
        ->saveDraftUsing(function (string $title, string $html, string $markdown): string {
            $post = Post::create(['title' => $title, 'body' => $html, 'published' => false]);

            return PostResource::getUrl('edit', ['record' => $post]);
        })
        ->navigationGroup('Content')
        ->navigationSort(20),
);
```

- `authorize()` decides who sees the page and may spend credits. Without it, everybody who can open the panel.
- `saveDraftUsing()` shows the button "Save as draft". Your closure saves the answer and returns the address where it is edited. The HTML is escaped, and scripts and images in an answer are removed.

A task takes from ten seconds to several minutes. The browser asks for the result every few seconds, so no request waits, and people can leave the page and come back. A person can read only the tasks they started.

## The action

```php
use Automatio\Filament\Actions\ResearchAction;

$table->recordActions([
    ResearchAction::make()
        ->question(fn (Company $record): string => "What does {$record->name} make, and who buys it?")
        ->saveInto('research'),
]);
```

![The action on a record](https://raw.githubusercontent.com/automatio-co/filament-automatio/main/docs/action.png)

- The person sees the question and can change it before it is sent.
- `saveInto('research')` saves the answer as Markdown, `saveInto('research', html: true)` as safe HTML.
- It needs a queue worker (`php artisan queue:work`), not the `sync` queue. With the `notifications` table and `databaseNotifications()` on the panel, the person gets a notification when the answer is there.

## What is sent where

Only the text of the form goes to automatio.ai, nothing else from your app. See the [privacy policy](https://automatio.ai/privacy). An AI writes the answers. Check the sources before you use them.

To call the agent from your own code, use the [Laravel package](https://github.com/automatio-co/laravel-automatio) that this plugin is built on.

MIT licence. Questions: support@automatio.ai
