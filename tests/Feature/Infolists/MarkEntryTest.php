<?php

use Filament\Actions\Testing\TestAction;
use Filament\Schemas\Schema;
use LaraZeus\Mark\Infolists\Components\MarkEntry;
use LaraZeus\Mark\Models\MarkBookmark;
use LaraZeus\Mark\Tests\Fixtures\MarkInfolistComponent;
use LaraZeus\Mark\Tests\Models\Markable;
use LaraZeus\Mark\Tests\Models\Marker;
use Livewire\Livewire;

it('renders mark entries and hint MarkAction in a Filament infolist', function () {
    $marker = Marker::factory()->create();
    $markable = Markable::factory()->create();

    $this->actingAs($marker);

    $markable->ratings()->create([
        'marker_id' => $marker->getKey(),
        'value' => 4,
    ]);

    Livewire::test(MarkInfolistComponent::class, ['record' => $markable])
        ->assertOk()
        ->callAction(TestAction::make('bookmark')->schemaComponent('bookmarks'))
        ->assertHasNoActionErrors();

    expect(MarkBookmark::query()->where('marker_id', $marker->getKey())->value('value'))->toBe('1');
});

it('reads MarkEntry state without a relationship', function () {
    $markable = Markable::factory()->create();
    $markable->setAttribute('status', 'featured');

    $entry = MarkEntry::make('status')
        ->icons(['featured' => 'heroicon-o-star'])
        ->selectedIcons(['featured' => 'heroicon-s-star'])
        ->constantState('featured');

    expect($entry->getState())->toBe('featured');

    $recordEntry = MarkEntry::make('status')
        ->icons(['featured' => 'heroicon-o-star'])
        ->selectedIcons(['featured' => 'heroicon-s-star']);

    $livewire = new MarkInfolistComponent;
    $livewire->record = $markable;

    $schema = Schema::make($livewire)
        ->record($markable)
        ->components([$recordEntry]);

    $recordEntry->container($schema);

    expect($recordEntry->getState())->toBe('featured');
});

it('supports interactive MarkEntry rendering via Livewire MarkComponent', function () {
    $marker = Marker::factory()->create();
    $markable = Markable::factory()->create();

    $this->actingAs($marker);

    $entry = MarkEntry::make('likes')
        ->like()
        ->relationship('likes')
        ->interactive();

    $livewire = new MarkInfolistComponent;
    $livewire->record = $markable;

    $schema = Schema::make($livewire)
        ->record($markable)
        ->components([$entry]);

    expect($entry->isInteractive())->toBeTrue()
        ->and($schema->toHtml())->toContain('wire:snapshot');
});
