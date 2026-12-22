<?php

namespace LaraZeus\Mark\Forms\Concerns;

use Closure;
use Filament\Forms\Components\Field;
use Filament\Schemas\Components\Concerns\EntanglesStateWithSingularRelationship;
use Illuminate\Database\Eloquent\Model;
use LaraZeus\Mark\Concerns\InteractsWithMarkRelation;
use LaraZeus\Mark\NotPassed;

trait HasMarkRelations
{
    use EntanglesStateWithSingularRelationship;
    use InteractsWithMarkRelation;

    /**
     * @param  array<string|int, mixed>|Closure(): array<string|int, mixed> |null  $metadata
     */
    public function relationship(?string $name = null, array | Closure | null | NotPassed $metadata = new NotPassed): static
    {
        $this->hasMarkRelationship = true;
        $this->markRelationshipName = $name;
        $this->markMetadata = $metadata;

        $resolvedName = $this->evaluate($name) ?? $this->getName();

        $this->loadStateFromRelationshipsUsing(function (Model $record, Field $component) use ($resolvedName) {
            $component->state($this->getMarkValue($record, $resolvedName));
        });

        $this->saveRelationshipsUsing(function (Model $record, $state) use ($resolvedName) {
            $this->saveMarkValue($record, $state, $resolvedName);
        });

        $this->dehydrated(false);

        return $this;
    }
}
