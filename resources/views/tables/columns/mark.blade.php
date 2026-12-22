@php
    $state = $getState();
    $icons = $getIcons();
    $selectedIcons = $getSelectedIcons();
    $isDisabled = $isDisabled();
    $name = $getName();
    $recordKey = $getRecordKey();
@endphp

<div class="fi-ta-mark flex flex-wrap items-center gap-1 px-3 py-2">
    @foreach ($icons as $key => $icon)
        @php
            $isSelected = $column->isMarkValueSelected($state, $key);
            $resolvedIcon = $isSelected ? ($selectedIcons[$key] ?? $icon) : $icon;
            $resolvedColor = $isSelected ? ($column->getMarkColor($key) ?? 'primary') : 'gray';
            $nextValue = ($state !== null && (string) $state === (string) $key) ? null : $key;
        @endphp

        <x-filament::icon-button
            :color="$resolvedColor"
            :disabled="$isDisabled"
            :icon="$resolvedIcon"
            :wire:click="$isDisabled ? null : '$wire.updateTableColumnState(' . \Illuminate\Support\Js::from($name) . ', ' . \Illuminate\Support\Js::from($recordKey) . ', ' . \Illuminate\Support\Js::from($nextValue) . ')'"
            size="lg"
            :class="__('filament-panels::layout.direction') === 'rtl' ? '-scale-x-100' : ''"
        />
    @endforeach
</div>
