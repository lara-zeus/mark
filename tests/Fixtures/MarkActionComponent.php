<?php

namespace LaraZeus\Mark\Tests\Fixtures;

use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use LaraZeus\Mark\Actions\MarkAction;
use LaraZeus\Mark\Actions\MarkActionGroup;
use LaraZeus\Mark\Tests\Models\Markable;
use Livewire\Component;

class MarkActionComponent extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public Markable $record;

    public function mount(Markable $record): void
    {
        $this->record = $record;
    }

    public function bookmarkAction(): MarkAction
    {
        return MarkAction::make('bookmark')
            ->record($this->record)
            ->bookmark()
            ->relationship('bookmarks');
    }

    public function likeAction(): MarkAction
    {
        return MarkAction::make('like')
            ->record($this->record)
            ->like()
            ->colors([
                1 => 'success',
                0 => 'danger',
            ])
            ->relationship('likes');
    }

    public function ratingAction(): MarkAction
    {
        return MarkAction::make('rating')
            ->record($this->record)
            ->rating()
            ->relationship('ratings', metadata: ['source' => 'action']);
    }

    public function likeGroupAction(): MarkActionGroup
    {
        return MarkActionGroup::for('likesGroup')
            ->like()
            ->colors([
                1 => 'success',
                0 => 'danger',
            ])
            ->relationship('likes');
    }

    public function render(): string
    {
        return <<<'HTML'
            <div>
                {{ $this->bookmarkAction }}
                {{ $this->likeAction }}
                {{ $this->ratingAction }}
            </div>
        HTML;
    }
}
