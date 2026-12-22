<?php

namespace LaraZeus\Mark\Tables\Filters;

use Closure;
use Filament\Tables\Filters\TernaryFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use LaraZeus\Mark\Concerns\InteractsWithMarkRelation;

class MarkFilter extends TernaryFilter
{
    use InteractsWithMarkRelation {
        InteractsWithMarkRelation::relationship as baseMarkRelationship;
    }

    protected mixed $markFilterValue = null;

    protected bool $hasMarkFilterValue = false;

    protected function setUp(): void
    {
        parent::setUp();

        $this->queries(
            true: fn (Builder $query): Builder => $this->applyMarkConstraint($query, true),
            false: fn (Builder $query): Builder => $this->applyMarkConstraint($query, false),
            blank: fn (Builder $query): Builder => $query,
        );
    }

    public function relationship(string | Closure | null $name = null, string | Closure | null $titleAttribute = null, ?Closure $modifyQueryUsing = null, bool | Closure $hasEmptyOption = false): static
    {
        $this->hasMarkRelationship = true;
        $this->markRelationshipName = $name;

        return $this;
    }

    public function value(mixed $value): static
    {
        $this->markFilterValue = $value;
        $this->hasMarkFilterValue = true;

        return $this;
    }

    public function getMarkFilterValue(): mixed
    {
        return $this->markFilterValue;
    }

    /**
     * @param  Builder<Model>  $query
     * @return Builder<Model>
     */
    protected function applyMarkConstraint(Builder $query, bool $expected): Builder
    {
        $relation = $this->getMarkRelationshipName();
        $marker = $this->getMarker();

        $constraint = function (Builder $relationQuery) use ($marker): void {
            $relationQuery->whereBelongsTo($marker, 'marker');

            if ($this->hasMarkFilterValue) {
                $relationQuery->where('value', $this->evaluate($this->markFilterValue));
            }
        };

        return $expected
            ? $query->whereHas($relation, $constraint)
            : $query->whereDoesntHave($relation, $constraint);
    }
}
