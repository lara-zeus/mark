<?php

namespace LaraZeus\Mark\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\View\Component;

class Mark extends Component
{
    /**
     * @param  array<string|int|bool, string>|null  $icons
     * @param  array<string|int|bool, string>|null  $selectedIcons
     * @param  array<string>|null  $colors
     * @param  array<string|int, mixed>|null  $metadata
     */
    public function __construct(
        public Model $record,
        public string $type = 'like',
        public ?string $relationship = null,
        public ?array $icons = null,
        public ?array $selectedIcons = null,
        public ?array $colors = null,
        public ?bool $sequential = null,
        public ?array $metadata = null,
        public bool $disabled = false,
    ) {}

    public function render(): View
    {
        /** @var view-string $view */
        $view = 'zeus-mark::components.mark';

        return view($view);
    }
}
