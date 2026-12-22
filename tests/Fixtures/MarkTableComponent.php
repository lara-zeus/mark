<?php

namespace LaraZeus\Mark\Tests\Fixtures;

use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use LaraZeus\Mark\Actions\MarkAction;
use LaraZeus\Mark\Tables\Columns\MarkColumn;
use LaraZeus\Mark\Tables\Columns\MarkCountColumn;
use LaraZeus\Mark\Tables\Filters\MarkFilter;
use LaraZeus\Mark\Tests\Models\Markable;
use Livewire\Component;

class MarkTableComponent extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithSchemas;
    use InteractsWithTable;

    public function table(Table $table): Table
    {
        return $table
            ->query(Markable::query())
            ->columns([
                MarkColumn::make('bookmarks')
                    ->bookmark()
                    ->relationship('bookmarks'),
                MarkColumn::make('ratings')
                    ->rating()
                    ->relationship('ratings', metadata: ['source' => 'table']),
                MarkCountColumn::make('bookmarks_count')
                    ->bookmark(),
            ])
            ->filters([
                MarkFilter::make('bookmarks'),
                MarkFilter::make('liked')
                    ->relationship('likes')
                    ->value(1),
            ])
            ->recordActions([
                MarkAction::make('likes')
                    ->like()
                    ->relationship('likes'),
            ]);
    }

    public function render(): string
    {
        return <<<'HTML'
            <div>
                {{ $this->table }}
            </div>
        HTML;
    }
}
