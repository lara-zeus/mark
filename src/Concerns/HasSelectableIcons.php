<?php

namespace LaraZeus\Mark\Concerns;

use Closure;
use Illuminate\Contracts\Support\Arrayable;

trait HasSelectableIcons
{
    /**
     * @var array<string|int|bool, string>|Arrayable<array-key, string>|Closure|null
     */
    protected array | Arrayable | Closure | null $icons = null;

    /**
     * @var array<string|int|bool, string>|Arrayable<array-key, string>|Closure|null
     */
    protected array | Arrayable | Closure | null $selectedIcons = null;

    protected bool | Closure | null $isSequential = false;

    /**
     * @param  array<string|int|bool, string>|Arrayable<array-key, string>|Closure  $icons
     * @return $this
     */
    public function icons(array | Arrayable | Closure $icons): static
    {
        $this->icons = $icons;

        return $this;
    }

    /**
     * @return array<string|int|bool, string>
     */
    public function getIcons(): array
    {
        $icons = $this->evaluate($this->icons);

        if ($icons instanceof Arrayable) {
            $icons = $icons->toArray();
        }

        return $icons ?? [];
    }

    /**
     * @param  array<string|int|bool, string>|Arrayable<array-key, string>|Closure  $selectedIcons
     * @return $this
     */
    public function selectedIcons(array | Arrayable | Closure $selectedIcons): static
    {
        $this->selectedIcons = $selectedIcons;

        return $this;
    }

    /**
     * @return array<string|int|bool, string>
     */
    public function getSelectedIcons(): array
    {
        $selectedIcons = $this->evaluate($this->selectedIcons);

        if ($selectedIcons instanceof Arrayable) {
            $selectedIcons = $selectedIcons->toArray();
        }

        return $selectedIcons ?? [];
    }

    public function sequential(bool | Closure $isSequential = true): static
    {
        $this->isSequential = $isSequential;

        return $this;
    }

    public function isSequential(): bool
    {
        return (bool) $this->evaluate($this->isSequential);
    }

    public function isMarkValueSelected(mixed $state, string | int | bool $key): bool
    {
        if ($state === null) {
            return false;
        }

        if (! $this->isSequential()) {
            return (string) $state === (string) $key;
        }

        $keys = array_map(fn ($value) => (string) $value, array_keys($this->getIcons()));
        $currentIndex = array_search((string) $state, $keys, true);
        $keyIndex = array_search((string) $key, $keys, true);

        if ($currentIndex === false || $keyIndex === false) {
            return false;
        }

        return $keyIndex <= $currentIndex;
    }
}
