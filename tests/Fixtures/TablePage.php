<?php

namespace Abather\FilamentPanelCustomizer\Tests\Fixtures;

use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

class TablePage extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $slug = 'table';

    public function content(Schema $schema): Schema
    {
        return $schema->components([EmbeddedTable::make()]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->records(fn (): array => [['id' => 1, 'name' => 'Palm']])
            ->columns([TextColumn::make('name')]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('example')->requiresConfirmation()->action(fn () => null),
        ];
    }
}
