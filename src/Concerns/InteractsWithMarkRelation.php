<?php

namespace LaraZeus\Mark\Concerns;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use LaraZeus\Mark\NotPassed;
use RuntimeException;
use Throwable;

trait InteractsWithMarkRelation
{
    protected string | Closure | null $markRelationshipName = null;

    /**
     * @var array<string|int, mixed>|Closure(): array<string|int, mixed>|NotPassed|null
     */
    protected array | Closure | null | NotPassed $markMetadata = null;

    protected bool $hasMarkRelationship = false;

    /**
     * @param  array<string|int, mixed>|Closure(): array<string|int, mixed>|NotPassed|null  $metadata
     */
    public function relationship(?string $name = null, array | Closure | null | NotPassed $metadata = new NotPassed): static
    {
        $this->hasMarkRelationship = true;
        $this->markRelationshipName = $name;
        $this->markMetadata = $metadata;

        return $this;
    }

    public function hasMarkRelationship(): bool
    {
        return $this->hasMarkRelationship;
    }

    public function getMarkRelationshipName(): string
    {
        return $this->evaluate($this->markRelationshipName) ?? $this->getName();
    }

    /**
     * @return MorphOne<Model, Model>|MorphMany<Model, Model>
     *
     * @throws Throwable
     */
    protected function getMarkRelation(Model $record, ?string $name = null): MorphOne | MorphMany
    {
        $name ??= $this->getMarkRelationshipName();
        $relation = $record->{$name}();

        if ($relation instanceof MorphOne || $relation instanceof MorphMany) {
            return $relation;
        }

        throw new RuntimeException('Relation "' . $name . '" must be instance of ("' . MorphOne::class . '" || "' . MorphMany::class . '").');
    }

    protected function getMarker(): Model
    {
        $user = auth()->user();

        if ($user instanceof Model) {
            return $user;
        }

        throw new RuntimeException('Authenticated User must be instance of "' . Model::class . '".');
    }

    public function getMarkValue(?Model $record, ?string $name = null): mixed
    {
        if (! $record instanceof Model) {
            return null;
        }

        return $this->getMarkRelation($record, $name)
            ->whereBelongsTo($this->getMarker(), 'marker')
            ->value('value');
    }

    public function saveMarkValue(Model $record, mixed $value, ?string $name = null): mixed
    {
        $relation = $this->getMarkRelation($record, $name);
        $marker = $this->getMarker();

        if ($value === null) {
            $relation->whereBelongsTo($marker, 'marker')->delete();

            return null;
        }

        $attributes = [
            'marker_id' => $marker->getKey(),
        ];

        $values = ['value' => $value];

        if (! $this->markMetadata instanceof NotPassed && $this->markMetadata !== null) {
            $values += ['metadata' => $this->evaluate($this->markMetadata, ['record' => $record])];
        }

        $relation->updateOrCreate($attributes, $values);

        return $value;
    }

    public function toggleMarkValue(Model $record, mixed $value, ?string $name = null): mixed
    {
        $currentValue = $this->getMarkValue($record, $name);

        if ($currentValue !== null && (string) $currentValue === (string) $value) {
            return $this->saveMarkValue($record, null, $name);
        }

        return $this->saveMarkValue($record, $value, $name);
    }
}
