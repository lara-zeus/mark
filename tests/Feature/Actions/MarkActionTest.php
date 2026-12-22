<?php

use Illuminate\Support\Collection;
use LaraZeus\Mark\Actions\MarkAction;
use LaraZeus\Mark\Actions\MarkActionGroup;
use LaraZeus\Mark\Models\MarkBookmark;
use LaraZeus\Mark\Models\MarkLike;
use LaraZeus\Mark\Models\MarkRate;
use LaraZeus\Mark\Tests\Fixtures\MarkActionComponent;
use LaraZeus\Mark\Tests\Models\Markable;
use LaraZeus\Mark\Tests\Models\Marker;
use Livewire\Livewire;

it('toggles a single-icon bookmark mark action in one click', function () {
    $marker = Marker::factory()->create();
    $markable = Markable::factory()->create();

    $this->actingAs($marker);

    Livewire::test(MarkActionComponent::class, ['record' => $markable])
        ->assertOk()
        ->callAction('bookmark');

    expect(MarkBookmark::query()->where('marker_id', $marker->getKey())->value('value'))->toBe('1');

    Livewire::test(MarkActionComponent::class, ['record' => $markable])
        ->callAction('bookmark');

    expect(MarkBookmark::query()->where('marker_id', $marker->getKey())->exists())->toBeFalse();
});

it('handles multi-icon like and sequential rating mark actions with arguments and metadata', function () {
    $marker = Marker::factory()->create();
    $markable = Markable::factory()->create();

    $this->actingAs($marker);

    Livewire::test(MarkActionComponent::class, ['record' => $markable])
        ->callAction('like', arguments: ['value' => 1])
        ->callAction('rating', arguments: ['value' => 4]);

    expect(MarkLike::query()->where('marker_id', $marker->getKey())->value('value'))->toBe('1')
        ->and(MarkRate::query()->where('marker_id', $marker->getKey())->value('value'))->toBe('4')
        ->and(MarkRate::query()->where('marker_id', $marker->getKey())->value('metadata'))->toBe(['source' => 'action']);

    Livewire::test(MarkActionComponent::class, ['record' => $markable])
        ->callAction('like', arguments: ['value' => 0])
        ->callAction('rating', arguments: ['value' => 4]);

    expect(MarkLike::query()->where('marker_id', $marker->getKey())->value('value'))->toBe('0')
        ->and(MarkRate::query()->where('marker_id', $marker->getKey())->exists())->toBeFalse();
});

it('builds individual one-click actions in MarkActionGroup', function () {
    $marker = Marker::factory()->create();
    $markable = Markable::factory()->create();

    $this->actingAs($marker);

    $group = MarkActionGroup::for('likes')
        ->like()
        ->colors([1 => 'success', 0 => 'danger'])
        ->relationship('likes');

    $actions = $group->getActions();

    expect($group->getName())->toBe('likes')
        ->and($group->isButtonGroup())->toBeTrue()
        ->and($actions)->toHaveCount(2)
        ->and($actions[0])->toBeInstanceOf(MarkAction::class)
        ->and($actions[0]->getMarkTargetValue())->toBe(1)
        ->and($actions[1]->getMarkTargetValue())->toBe(0);
});

it('evaluates sequential selection and click handlers on MarkAction', function () {
    $marker = Marker::factory()->create();
    $markable = Markable::factory()->create();

    $this->actingAs($marker);

    $markable->ratings()->create([
        'marker_id' => $marker->getKey(),
        'value' => 3,
    ]);

    $action = MarkAction::make('ratings')
        ->record($markable)
        ->rating()
        ->relationship('ratings');

    expect($action->isRecordMarkValueSelected($markable, 1))->toBeTrue()
        ->and($action->isRecordMarkValueSelected($markable, 3))->toBeTrue()
        ->and($action->isRecordMarkValueSelected($markable, 4))->toBeFalse()
        ->and($action->isRecordMarkValueSelected($markable, 99))->toBeFalse()
        ->and($action->isRecordMarkValueSelected(null, 1))->toBeFalse()
        ->and($action->getView())->toBe('zeus-mark::actions.mark');

    $singleValueAction = MarkAction::make('rating_3')
        ->record($markable)
        ->rating()
        ->value(3)
        ->relationship('ratings');

    expect($singleValueAction->getIcon())->toBe('heroicon-s-star');
});

it('handles MarkAction edge cases, Arrayable colors, and MarkActionGroup syncing', function () {
    $marker = Marker::factory()->create();
    $markable = Markable::factory()->create();

    $emptyAction = MarkAction::make('empty');
    expect($emptyAction->getIcon())->toBeNull()
        ->and($emptyAction->getColor())->toBeNull()
        ->and($emptyAction->hasExplicitMarkValue())->toBeFalse()
        ->and($emptyAction->getMarkValue(null))->toBeNull();

    $emptyAction->call();

    $group = MarkActionGroup::for('custom')
        ->icons([])
        ->icons([1 => 'heroicon-o-star', 2 => 'heroicon-o-star'])
        ->selectedIcons([1 => 'heroicon-s-star', 2 => 'heroicon-s-star'])
        ->colors(Collection::make([1 => 'warning', 2 => 'warning']))
        ->sequential();

    expect($group->getActions())->toHaveCount(2)
        ->and($group->getMarkColors())->toBe([1 => 'warning', 2 => 'warning']);

    $this->actingAs($marker);

    $noValueAction = MarkAction::make('empty_rel')->relationship('likes');
    $noValueAction->record($markable)->call();
    expect(MarkLike::query()->count())->toBe(0);
});

it('throws when mark relation is invalid or marker is unauthenticated', function () {
    $markable = Markable::factory()->create();

    $action = MarkAction::make('invalid')
        ->record($markable)
        ->bookmark()
        ->relationship('bookmarkedBy');

    expect(fn () => $action->getMarkValue($markable))
        ->toThrow(RuntimeException::class, 'Relation "bookmarkedBy"');

    auth()->logout();

    $authAction = MarkAction::make('bookmarks')
        ->record($markable)
        ->bookmark()
        ->relationship('bookmarks');

    expect(fn () => $authAction->getMarkValue($markable))
        ->toThrow(RuntimeException::class, 'Authenticated User must be instance of');
});
