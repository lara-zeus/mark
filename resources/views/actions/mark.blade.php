@php
    $record = $action->getRecord();
    $icons = $action->getIcons();
    $selectedIcons = $action->getSelectedIcons();
    $isDisabled = $action->isDisabled();
@endphp

<div class="flex flex-wrap items-center gap-1 sm:gap-2">
    @foreach ($icons as $key => $icon)
        @php
            $isSelected = $action->isRecordMarkValueSelected($record, $key);
            $resolvedIcon = $isSelected ? ($selectedIcons[$key] ?? $icon) : $icon;
            $resolvedColor = $isSelected ? ($action->getMarkColor($key) ?? 'primary') : 'gray';
            $clickHandler = $isDisabled ? null : $action->getMarkClickHandler($key);
        @endphp

        <x-filament::icon-button
            :color="$resolvedColor"
            :disabled="$isDisabled"
            :icon="$resolvedIcon"
            :wire:click="$clickHandler"
            size="xl"
            :class="__('filament-panels::layout.direction') === 'rtl' ? '-scale-x-100' : ''"
        />
    @endforeach
</div>
