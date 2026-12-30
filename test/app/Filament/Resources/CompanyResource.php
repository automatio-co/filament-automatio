<?php

namespace App\Filament\Resources;

use App\Models\Company;
use Automatio\Filament\Actions\ResearchAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\EditRecord;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([TextInput::make('name'), Textarea::make('research')->rows(12)]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([TextColumn::make('name'), TextColumn::make('research')->limit(60)])->poll('2s')->recordActions([
            ResearchAction::make()
                ->question(fn (Company $record): string => "What does {$record->name} make, and who buys it?")
                ->saveInto('research'),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListCompany::route('/'), 'edit' => EditCompany::route('/{record}/edit')];
    }
}

class ListCompany extends ListRecords
{
    protected static string $resource = CompanyResource::class;
}

class EditCompany extends EditRecord
{
    protected static string $resource = CompanyResource::class;
}
