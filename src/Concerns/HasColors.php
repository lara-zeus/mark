<?php

namespace LaraZeus\Mark\Concerns;

use Closure;
use Illuminate\Contracts\Support\Arrayable;

trait HasColors
{
    /**
     * @var array<string>|Arrayable<array-key, string>|Closure|null
     */
    protected array | Arrayable | Closure | null $markColors = null;

    /**
     * @param  array<string>|Arrayable<array-key, string>|Closure|null  $colors
     * @return $this
     */
    public function colors(array | Arrayable | Closure | null $colors): static
    {
        $this->markColors = $colors;

        return $this;
    }

    /**
     * @return string|array<string>|null
     */
    public function getMarkColor(mixed $value): string | array | null
    {
        return $this->getMarkColors()[$value] ?? null;
    }

    /**
     * @return array<string>
     */
    public function getMarkColors(): array
    {
        $colors = $this->evaluate($this->markColors);

        if ($colors instanceof Arrayable) {
            $colors = $colors->toArray();
        }

        return $colors ?? [];
    }
}
