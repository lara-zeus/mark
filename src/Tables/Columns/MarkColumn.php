<?php

namespace LaraZeus\Mark\Tables\Columns;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\Concerns\CanBeValidated;
use Filament\Tables\Columns\Concerns\CanUpdateState;
use Filament\Tables\Columns\Contracts\Editable;
use Illuminate\Database\Eloquent\Model;
use LaraZeus\Mark\Concerns\HasColors;
use LaraZeus\Mark\Concerns\HasMarkPresets;
use LaraZeus\Mark\Concerns\HasSelectableIcons;
use LaraZeus\Mark\Concerns\InteractsWithMarkRelation;

class MarkColumn extends Column implements Editable
{
    use CanBeValidated;
    use CanUpdateState;
    use HasColors;
    use HasMarkPresets;
    use HasSelectableIcons;
    use InteractsWithMarkRelation;

    protected string $view = 'zeus-mark::tables.columns.mark';

    protected function setUp(): void
    {
        parent::setUp();

        $this->disabledClick();

        $this->getStateUsing(function (Model $record): mixed {
            if ($this->hasMarkRelationship()) {
                return $this->getMarkValue($record);
            }

            return data_get($record, $this->getName());
        });

        $this->updateStateUsing(function (Model $record, mixed $state): mixed {
            if ($this->hasMarkRelationship()) {
                return $this->saveMarkValue($record, $state);
            }

            $record->setAttribute($this->getName(), $state);
            $record->save();

            return $state;
        });
    }
}
