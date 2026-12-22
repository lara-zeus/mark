<?php

namespace LaraZeus\Mark\Forms\Components;

use Filament\Forms\Components\Field;
use LaraZeus\Mark\Concerns\HasColors;
use LaraZeus\Mark\Concerns\HasMarkPresets;
use LaraZeus\Mark\Concerns\HasSelectableIcons;
use LaraZeus\Mark\Forms\Concerns\HasMarkRelations;

class Mark extends Field
{
    use HasColors;
    use HasMarkPresets;
    use HasMarkRelations;
    use HasSelectableIcons;

    protected string $view = 'zeus-mark::forms.components.mark';

    protected function afterMarkPresetApplied(): static
    {
        return $this->in(array_keys($this->getIcons()));
    }
}
