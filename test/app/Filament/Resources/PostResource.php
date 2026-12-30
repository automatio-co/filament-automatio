<?php

namespace App\Filament\Resources;

use App\Models\Post;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Pages\EditRecord;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([TextInput::make('title'), RichEditor::make('body'), Toggle::make('published')]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([TextColumn::make('title'), TextColumn::make('body')->limit(60)])->poll('2s')->recordActions([]);
    }

    public static function getPages(): array
    {
        return ['index' => ListPost::route('/'), 'edit' => EditPost::route('/{record}/edit')];
    }
}

class ListPost extends ListRecords
{
    protected static string $resource = PostResource::class;
}

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;
}
