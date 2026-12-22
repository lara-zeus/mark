<?php

use Filament\Actions\Testing\TestAction;
use LaraZeus\Mark\Models\MarkBookmark;
use LaraZeus\Mark\Models\MarkLike;
use LaraZeus\Mark\Models\MarkRate;
use LaraZeus\Mark\Tables\Columns\MarkColumn;
use LaraZeus\Mark\Tests\Fixtures\MarkTableComponent;
use LaraZeus\Mark\Tests\Models\Markable;
use LaraZeus\Mark\Tests\Models\Marker;
use Livewire\Livewire;

it('renders mark columns and mark record actions in a Filament table', function () {
    $marker = Marker::factory()->create();
    $markable = Markable::factory()->create();

    $this->actingAs($marker);

    Livewire::test(MarkTableComponent::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$markable])
        ->call('updateTableColumnState', 'bookmarks', (string) $markable->getKey(), 1)
        ->call('updateTableColumnState', 'ratings', (string) $markable->getKey(), 5)
        ->callAction(TestAction::make('likes')->table($markable)->arguments(['value' => 1]))
        ->assertHasNoTableActionErrors();

    expect(MarkBookmark::query()->where('marker_id', $marker->getKey())->value('value'))->toBe('1')
        ->and(MarkRate::query()->where('marker_id', $marker->getKey())->value('value'))->toBe('5')
        ->and(MarkRate::query()->where('marker_id', $marker->getKey())->value('metadata'))->toBe(['source' => 'table'])
        ->and(MarkLike::query()->where('marker_id', $marker->getKey())->value('value'))->toBe('1');
});

it('reads and updates MarkColumn state without a relationship', function () {
    $marker = Marker::factory()->create();
    $markable = Markable::factory()->create();

    $rate = MarkRate::create([
        'marker_id' => $marker->getKey(),
        'markable_id' => $markable->getKey(),
        'markable_type' => $markable->getMorphClass(),
        'value' => '2',
    ]);

    $this->actingAs($marker);

    $table = Livewire::test(MarkTableComponent::class)->instance()->getTable();

    $column = MarkColumn::make('value')
        ->table($table)
        ->rating()
        ->record($rate);

    expect($column->getState())->toBe('2');

    $column->updateState('5');

    expect($rate->fresh()->value)->toBe('5');
});
