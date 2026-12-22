<?php

namespace LaraZeus\Mark\Tests\Fixtures;

use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use LaraZeus\Mark\Actions\MarkAction;
use LaraZeus\Mark\Infolists\Components\MarkEntry;
use LaraZeus\Mark\Tests\Models\Markable;
use Livewire\Component;

class MarkInfolistComponent extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public Markable $record;

    public function mount(Markable $record): void
    {
        $this->record = $record;
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->record($this->record)
            ->components([
                MarkEntry::make('bookmarks')
                    ->bookmark()
                    ->relationship('bookmarks')
                    ->hintAction(
                        MarkAction::make('bookmark')
                            ->bookmark()
                            ->relationship('bookmarks')
                    ),
                MarkEntry::make('ratings')
                    ->rating()
                    ->relationship('ratings'),
            ]);
    }

    public function render(): string
    {
        return <<<'HTML'
            <div>
                {{ $this->infolist }}
            </div>
        HTML;
    }
}
