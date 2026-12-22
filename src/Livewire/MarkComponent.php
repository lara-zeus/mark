<?php

namespace LaraZeus\Mark\Livewire;

use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use LaraZeus\Mark\Actions\MarkAction;
use LaraZeus\Mark\NotPassed;
use Livewire\Component;

class MarkComponent extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public Model $record;

    public string $type = 'like';

    public ?string $relationship = null;

    /**
     * @var array<string|int|bool, string>|null
     */
    public ?array $icons = null;

    /**
     * @var array<string|int|bool, string>|null
     */
    public ?array $selectedIcons = null;

    /**
     * @var array<string>|null
     */
    public ?array $colors = null;

    public ?bool $sequential = null;

    /**
     * @var array<string|int, mixed>|null
     */
    public ?array $metadata = null;

    public bool $disabled = false;

    public function markAction(): MarkAction
    {
        $action = MarkAction::make('mark')
            ->record($this->record);

        if ($this->icons !== null) {
            $action
                ->icons($this->icons)
                ->selectedIcons($this->selectedIcons ?? $this->icons);
        } else {
            $action->type($this->type);
        }

        if ($this->colors !== null) {
            $action->colors($this->colors);
        }

        if ($this->sequential !== null) {
            $action->sequential($this->sequential);
        }

        $action->relationship(
            $this->relationship ?? $this->type,
            $this->metadata ?? new NotPassed,
        );

        if ($this->disabled) {
            $action->disabled();
        }

        return $action;
    }

    public function render(): View
    {
        /** @var view-string $view */
        $view = 'zeus-mark::livewire.mark';

        return view($view);
    }
}
