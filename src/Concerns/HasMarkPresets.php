<?php

namespace LaraZeus\Mark\Concerns;

use InvalidArgumentException;
use LaraZeus\Mark\Facades\Mark as MarkFacade;

trait HasMarkPresets
{
    public function like(): static
    {
        return $this
            ->icons([
                true => 'heroicon-o-hand-thumb-up',
                false => 'heroicon-o-hand-thumb-down',
            ])
            ->selectedIcons([
                true => 'heroicon-s-hand-thumb-up',
                false => 'heroicon-s-hand-thumb-down',
            ])
            ->afterMarkPresetApplied();
    }

    public function bookmark(): static
    {
        return $this
            ->icons([
                true => 'heroicon-o-bookmark',
            ])
            ->selectedIcons([
                true => 'heroicon-s-bookmark',
            ])
            ->afterMarkPresetApplied();
    }

    public function rating(): static
    {
        return $this
            ->icons(array_fill(1, 5, 'heroicon-o-star'))
            ->selectedIcons(array_fill(1, 5, 'heroicon-s-star'))
            ->sequential()
            ->afterMarkPresetApplied();
    }

    public function type(string $name): static
    {
        $preset = match ($name) {
            'like' => fn (): static => $this->like(),
            'bookmark' => fn (): static => $this->bookmark(),
            'rating' => fn (): static => $this->rating(),
            default => MarkFacade::getType($name),
        };

        if ($preset === null) {
            throw new InvalidArgumentException("Mark type [{$name}] is not registered.");
        }

        $preset($this);

        return $this->afterMarkPresetApplied();
    }

    protected function afterMarkPresetApplied(): static
    {
        return $this;
    }
}
