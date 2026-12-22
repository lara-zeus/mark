<?php

namespace LaraZeus\Mark\Actions;

use Filament\Actions\Action;
use Illuminate\Database\Eloquent\Model;
use LaraZeus\Mark\Concerns\HasColors;
use LaraZeus\Mark\Concerns\HasMarkPresets;
use LaraZeus\Mark\Concerns\HasSelectableIcons;
use LaraZeus\Mark\Concerns\InteractsWithMarkRelation;

class MarkAction extends Action
{
    use HasColors;
    use HasMarkPresets;
    use HasSelectableIcons;
    use InteractsWithMarkRelation;

    protected mixed $markValue = null;

    protected bool $hasExplicitMarkValue = false;

    protected function setUp(): void
    {
        parent::setUp();

        $this->defaultView(static::ICON_BUTTON_VIEW);

        $this->icon(function (?Model $record): ?string {
            $icons = $this->getIcons();
            $selectedIcons = $this->getSelectedIcons();
            $key = $this->resolveSingleMarkKey($icons);

            if ($key === null) {
                return null;
            }

            if ($this->isRecordMarkValueSelected($record, $key)) {
                return $selectedIcons[$key] ?? $icons[$key] ?? null;
            }

            return $icons[$key] ?? null;
        });

        $this->color(function (?Model $record): string | array | null {
            $icons = $this->getIcons();
            $key = $this->resolveSingleMarkKey($icons);

            if ($key === null) {
                return null;
            }

            if ($this->isRecordMarkValueSelected($record, $key)) {
                return $this->getMarkColor($key) ?? 'primary';
            }

            return 'gray';
        });

        $this->action(function (array $arguments, ?Model $record): void {
            if (! $record instanceof Model || ! $this->hasMarkRelationship()) {
                return;
            }

            $icons = $this->getIcons();
            $targetValue = array_key_exists('value', $arguments)
                ? $arguments['value']
                : $this->resolveSingleMarkKey($icons);

            if ($targetValue === null) {
                return;
            }

            $this->toggleMarkValue($record, $targetValue);
        });
    }

    public function value(mixed $value): static
    {
        $this->markValue = $value;
        $this->hasExplicitMarkValue = true;

        return $this;
    }

    public function getMarkTargetValue(): mixed
    {
        return $this->hasExplicitMarkValue ? $this->markValue : null;
    }

    public function hasExplicitMarkValue(): bool
    {
        return $this->hasExplicitMarkValue;
    }

    /**
     * @return view-string
     */
    public function getView(): string
    {
        if (! $this->hasExplicitMarkValue && count($this->getIcons()) > 1) {
            /** @var view-string $view */
            $view = 'zeus-mark::actions.mark';

            return $view;
        }

        return parent::getView();
    }

    public function isRecordMarkValueSelected(?Model $record, string | int | bool $key): bool
    {
        if (! $record instanceof Model || ! $this->hasMarkRelationship()) {
            return false;
        }

        return $this->isMarkValueSelected($this->getMarkValue($record), $key);
    }

    /**
     * @param  array<string|int|bool, string>  $icons
     */
    protected function resolveSingleMarkKey(array $icons): string | int | bool | null
    {
        if ($this->hasExplicitMarkValue) {
            return $this->markValue;
        }

        if (count($icons) === 1) {
            return array_key_first($icons);
        }

        return null;
    }

    public function getMarkClickHandler(string | int | bool $key): ?string
    {
        $previousArguments = $this->arguments;
        $this->arguments(['value' => $key]);
        $handler = $this->getLivewireClickHandler();
        $this->arguments($previousArguments);

        return $handler;
    }
}
