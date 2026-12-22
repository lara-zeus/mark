@php
    $state = $getState();
    $icons = $getIcons();
    $selectedIcons = $getSelectedIcons();
    $record = $entry->getRecord();
@endphp

<x-dynamic-component
    :component="$getEntryWrapperView()"
    :entry="$entry"
>
    @if ($entry->isInteractive() && $record instanceof \Illuminate\Database\Eloquent\Model)
        <livewire:zeus-mark
            :record="$record"
            :relationship="$entry->hasMarkRelationship() ? $entry->getMarkRelationshipName() : $entry->getName()"
            :icons="$icons"
            :selected-icons="$selectedIcons"
            :colors="$entry->getMarkColors()"
            :sequential="$entry->isSequential()"
            :key="'mark-entry-' . $entry->getName() . '-' . $record->getKey()"
        />
    @else
        <div class="flex flex-wrap items-center gap-1 sm:gap-2">
            @foreach ($icons as $key => $icon)
                @php
                    $isSelected = $entry->isMarkValueSelected($state, $key);
                    $resolvedIcon = $isSelected ? ($selectedIcons[$key] ?? $icon) : $icon;
                    $resolvedColor = $isSelected ? ($entry->getMarkColor($key) ?? 'primary') : 'gray';
                @endphp

                <x-filament::icon
                    :icon="$resolvedIcon"
                    @class([
                        'h-5 w-5',
                        __('filament-panels::layout.direction') === 'rtl' ? '-scale-x-100' : '',
                    ])
                    :style="'color: var(--' . (is_string($resolvedColor) ? $resolvedColor : 'primary') . '-500)'"
                />
            @endforeach
        </div>
    @endif
</x-dynamic-component>
