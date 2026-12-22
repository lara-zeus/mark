<?php

namespace LaraZeus\Mark\Actions;

use Closure;
use Filament\Actions\ActionGroup;
use Illuminate\Contracts\Support\Arrayable;
use LaraZeus\Mark\Concerns\HasColors;
use LaraZeus\Mark\Concerns\HasMarkPresets;
use LaraZeus\Mark\Concerns\HasSelectableIcons;
use LaraZeus\Mark\Concerns\InteractsWithMarkRelation;
use LaraZeus\Mark\NotPassed;

class MarkActionGroup extends ActionGroup
{
    use HasColors {
        HasColors::colors as baseMarkColors;
    }
    use HasMarkPresets;
    use HasSelectableIcons {
        HasSelectableIcons::icons as baseMarkIcons;
        HasSelectableIcons::selectedIcons as baseMarkSelectedIcons;
        HasSelectableIcons::sequential as baseMarkSequential;
    }
    use InteractsWithMarkRelation {
        InteractsWithMarkRelation::relationship as baseMarkRelationship;
    }

    protected string $markName = 'mark';

    /**
     * @param  array<MarkAction | ActionGroup>  $actions
     */
    public static function make(array $actions = []): static
    {
        return parent::make($actions);
    }

    public static function for(string $name): static
    {
        return static::make()->name($name);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->buttonGroup();
    }

    public function name(string $name): static
    {
        $this->markName = $name;

        return $this->syncMarkActions();
    }

    public function getName(): string
    {
        return $this->markName;
    }

    /**
     * @param  array<string|int|bool, string>|Arrayable<array-key, string>|Closure  $icons
     */
    public function icons(array | Arrayable | Closure $icons): static
    {
        $this->baseMarkIcons($icons);

        return $this->syncMarkActions();
    }

    /**
     * @param  array<string|int|bool, string>|Arrayable<array-key, string>|Closure  $selectedIcons
     */
    public function selectedIcons(array | Arrayable | Closure $selectedIcons): static
    {
        $this->baseMarkSelectedIcons($selectedIcons);

        return $this->syncMarkActions();
    }

    public function sequential(bool | Closure $isSequential = true): static
    {
        $this->baseMarkSequential($isSequential);

        return $this->syncMarkActions();
    }

    /**
     * @param  array<string>|Arrayable<array-key, string>|Closure|null  $colors
     */
    public function colors(array | Arrayable | Closure | null $colors): static
    {
        $this->baseMarkColors($colors);

        return $this->syncMarkActions();
    }

    /**
     * @param  array<string|int, mixed>|Closure(): array<string|int, mixed>|NotPassed|null  $metadata
     */
    public function relationship(?string $name = null, array | Closure | null | NotPassed $metadata = new NotPassed): static
    {
        $this->baseMarkRelationship($name, $metadata);

        return $this->syncMarkActions();
    }

    protected function afterMarkPresetApplied(): static
    {
        return $this->syncMarkActions();
    }

    protected function syncMarkActions(): static
    {
        $icons = $this->getIcons();

        if ($icons === []) {
            return $this;
        }

        $selectedIcons = $this->getSelectedIcons();
        $colors = $this->getMarkColors();
        $isSequential = $this->isSequential();
        $hasRelationship = $this->hasMarkRelationship();
        $relationshipName = $hasRelationship ? $this->getMarkRelationshipName() : null;
        $metadata = $this->markMetadata;

        $actions = [];

        foreach (array_keys($icons) as $key) {
            $action = MarkAction::make("{$this->markName}_{$key}")
                ->icons($icons)
                ->selectedIcons($selectedIcons)
                ->colors($colors)
                ->sequential($isSequential)
                ->value($key)
                ->hiddenLabel();

            if ($hasRelationship) {
                $action->relationship($relationshipName, $metadata);
            }

            $actions[] = $action;
        }

        return $this->actions($actions);
    }
}
