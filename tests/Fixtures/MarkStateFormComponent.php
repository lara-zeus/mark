<?php

namespace LaraZeus\Mark\Tests\Fixtures;

use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use LaraZeus\Mark\Forms\Components\Mark;
use Livewire\Component;

class MarkStateFormComponent extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    public bool $disabled = false;

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(bool $disabled = false): void
    {
        $this->disabled = $disabled;
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Mark::make('rating')
                    ->rating()
                    ->disabled($this->disabled),
            ]);
    }

    public function render(): string
    {
        return <<<'HTML'
            <div>
                {{ $this->form }}
            </div>
        HTML;
    }
}
