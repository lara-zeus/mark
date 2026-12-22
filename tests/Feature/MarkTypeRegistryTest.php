<?php

use LaraZeus\Mark\Actions\MarkAction;
use LaraZeus\Mark\Facades\Mark as MarkFacade;
use LaraZeus\Mark\Forms\Components\Mark as MarkField;
use LaraZeus\Mark\Infolists\Components\MarkEntry;
use LaraZeus\Mark\Tables\Columns\MarkColumn;

afterEach(function () {
    MarkFacade::clearTypes();
});

it('registers and applies custom mark types across form, action, column, and entry', function () {
    MarkFacade::registerType('upvote', function ($mark) {
        $mark
            ->icons([1 => 'heroicon-o-arrow-up'])
            ->selectedIcons([1 => 'heroicon-s-arrow-up'])
            ->colors([1 => 'success']);
    });

    expect(MarkFacade::hasType('upvote'))->toBeTrue()
        ->and(MarkFacade::hasType('missing'))->toBeFalse();

    $field = MarkField::make('upvotes')->type('upvote');
    $action = MarkAction::make('upvotes')->type('upvote');
    $column = MarkColumn::make('upvotes')->type('upvote');
    $entry = MarkEntry::make('upvotes')->type('upvote');

    expect($field->getIcons())->toBe([1 => 'heroicon-o-arrow-up'])
        ->and($action->getSelectedIcons())->toBe([1 => 'heroicon-s-arrow-up'])
        ->and($column->getMarkColors())->toBe([1 => 'success'])
        ->and($entry->getIcons())->toBe([1 => 'heroicon-o-arrow-up']);
});

it('applies built-in types via type() helper', function () {
    $action = MarkAction::make('likes')->type('like');
    $bookmark = MarkAction::make('bookmarks')->type('bookmark');
    $rating = MarkAction::make('ratings')->type('rating');

    expect($action->getIcons())->toHaveKeys([1, 0])
        ->and($bookmark->getIcons())->toHaveKey(1)
        ->and($rating->isSequential())->toBeTrue();
});

it('throws an exception when using an unregistered mark type', function () {
    MarkAction::make('unknown')->type('non_existent');
})->throws(InvalidArgumentException::class, 'Mark type [non_existent] is not registered.');
