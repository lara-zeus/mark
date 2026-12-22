<?php

use LaraZeus\Mark\Tables\Filters\MarkFilter;
use LaraZeus\Mark\Tests\Fixtures\MarkTableComponent;
use LaraZeus\Mark\Tests\Models\Markable;
use LaraZeus\Mark\Tests\Models\Marker;
use Livewire\Livewire;

it('filters table records by marked and unmarked state with MarkFilter', function () {
    $marker = Marker::factory()->create();
    $bookmarked = Markable::factory()->create();
    $unbookmarked = Markable::factory()->create();

    $bookmarked->bookmarks()->create([
        'marker_id' => $marker->getKey(),
        'value' => 1,
    ]);

    $bookmarked->likes()->create([
        'marker_id' => $marker->getKey(),
        'value' => 1,
    ]);

    $unbookmarked->likes()->create([
        'marker_id' => $marker->getKey(),
        'value' => 0,
    ]);

    $this->actingAs($marker);

    Livewire::test(MarkTableComponent::class)
        ->assertCanSeeTableRecords([$bookmarked, $unbookmarked])
        ->filterTable('bookmarks', true)
        ->assertCanSeeTableRecords([$bookmarked])
        ->assertCanNotSeeTableRecords([$unbookmarked])
        ->filterTable('bookmarks', false)
        ->assertCanSeeTableRecords([$unbookmarked])
        ->assertCanNotSeeTableRecords([$bookmarked])
        ->resetTableFilters()
        ->filterTable('liked', true)
        ->assertCanSeeTableRecords([$bookmarked])
        ->assertCanNotSeeTableRecords([$unbookmarked]);

    $filter = MarkFilter::make('liked')->relationship('likes')->value(1);
    expect($filter->getMarkFilterValue())->toBe(1);
});
