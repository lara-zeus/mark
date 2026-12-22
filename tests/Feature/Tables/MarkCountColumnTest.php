<?php

use Illuminate\Support\Collection;
use LaraZeus\Mark\Facades\Mark as MarkFacade;
use LaraZeus\Mark\Tables\Columns\MarkCountColumn;
use LaraZeus\Mark\Tests\Fixtures\MarkTableComponent;
use LaraZeus\Mark\Tests\Models\Markable;
use LaraZeus\Mark\Tests\Models\Marker;
use Livewire\Livewire;

afterEach(function () {
    MarkFacade::clearTypes();
});

it('renders MarkCountColumn with counts, icon, and non-searchable defaults', function () {
    $marker = Marker::factory()->create();
    $markable = Markable::factory()->create();

    $markable->bookmarks()->create([
        'marker_id' => $marker->getKey(),
        'value' => 1,
    ]);

    $this->actingAs($marker);

    Livewire::test(MarkTableComponent::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$markable])
        ->assertTableColumnStateSet('bookmarks_count', 1, $markable);
});

it('configures MarkCountColumn relationship, label, icon, and custom type colors', function () {
    MarkFacade::registerType('upvote', function ($mark) {
        $mark
            ->icons([1 => 'heroicon-o-arrow-up'])
            ->selectedIcons([1 => 'heroicon-s-arrow-up'])
            ->colors([1 => 'success']);
    });

    $column = MarkCountColumn::make('upvotes')
        ->type('upvote')
        ->relationship('likes');

    expect($column->isSearchable())->toBeFalse()
        ->and($column->getCountRelationshipName())->toBe('likes')
        ->and($column->getIcon(1))->toBe('heroicon-s-arrow-up')
        ->and($column->getColor(1))->toBe('success');

    $countNamedColumn = MarkCountColumn::make('bookmarks_count')->bookmark();

    expect($countNamedColumn->getCountRelationshipName())->toBe('bookmarks')
        ->and($countNamedColumn->getLabel())->toBe('Bookmarks')
        ->and($countNamedColumn->getIcon(1))->toBe('heroicon-s-bookmark');

    $collectionColumn = MarkCountColumn::make('likes')
        ->icons(Collection::make([1 => 'heroicon-o-heart']))
        ->selectedIcons(Collection::make([1 => 'heroicon-s-heart']));

    expect($collectionColumn->getIcons())->toBe([1 => 'heroicon-o-heart'])
        ->and($collectionColumn->getSelectedIcons())->toBe([1 => 'heroicon-s-heart']);
});
