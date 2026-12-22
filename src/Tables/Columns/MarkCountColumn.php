<?php

namespace LaraZeus\Mark\Tables\Columns;

use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use LaraZeus\Mark\Concerns\HasColors;
use LaraZeus\Mark\Concerns\HasMarkPresets;
use LaraZeus\Mark\Concerns\HasSelectableIcons;

class MarkCountColumn extends TextColumn
{
    use HasColors;
    use HasMarkPresets;
    use HasSelectableIcons;

    protected ?string $countRelationshipName = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->searchable(false);
        $this->numeric();

        $relation = $this->resolveDefaultCountRelationship();
        $this->relationship($relation);

        if (Str::endsWith($this->getName(), '_count')) {
            $this->label(Str::headline($relation));
        }

        $this->getStateUsing(function (Model $record): int {
            $attribute = "{$this->getCountRelationshipName()}_count";

            return (int) ($record->getAttribute($attribute) ?? 0);
        });
    }

    public function relationship(string $name): static
    {
        $this->countRelationshipName = $name;

        return $this->counts($name);
    }

    public function getCountRelationshipName(): string
    {
        return $this->countRelationshipName ?? $this->resolveDefaultCountRelationship();
    }

    protected function resolveDefaultCountRelationship(): string
    {
        $name = $this->getName();

        return Str::endsWith($name, '_count')
            ? Str::beforeLast($name, '_count')
            : $name;
    }

    protected function afterMarkPresetApplied(): static
    {
        $icons = $this->getIcons();
        $selectedIcons = $this->getSelectedIcons();
        $firstKey = array_key_first($icons);

        if ($firstKey !== null) {
            $this->icon($selectedIcons[$firstKey] ?? $icons[$firstKey]);

            if (($color = $this->getMarkColor($firstKey)) !== null) {
                $this->color($color);
            }
        }

        return $this;
    }
}
