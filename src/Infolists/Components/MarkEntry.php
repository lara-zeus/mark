<?php

namespace LaraZeus\Mark\Infolists\Components;

use Closure;
use Filament\Infolists\Components\Entry;
use Illuminate\Database\Eloquent\Model;
use LaraZeus\Mark\Concerns\HasColors;
use LaraZeus\Mark\Concerns\HasMarkPresets;
use LaraZeus\Mark\Concerns\HasSelectableIcons;
use LaraZeus\Mark\Concerns\InteractsWithMarkRelation;

class MarkEntry extends Entry
{
    use HasColors;
    use HasMarkPresets;
    use HasSelectableIcons;
    use InteractsWithMarkRelation;

    protected string $view = 'zeus-mark::infolists.components.mark';

    protected bool | Closure $isInteractive = false;

    protected function setUp(): void
    {
        parent::setUp();

        $this->getStateUsing(function (Model $record): mixed {
            if ($this->hasMarkRelationship()) {
                return $this->getMarkValue($record);
            }

            return data_get($record, $this->getName());
        });
    }

    public function interactive(bool | Closure $condition = true): static
    {
        $this->isInteractive = $condition;

        return $this;
    }

    public function isInteractive(): bool
    {
        return (bool) $this->evaluate($this->isInteractive);
    }
}
