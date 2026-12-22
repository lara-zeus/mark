<?php

use Illuminate\Support\Facades\Blade;
use LaraZeus\Mark\Facades\Mark as MarkFacade;
use LaraZeus\Mark\Livewire\MarkComponent;
use LaraZeus\Mark\Models\MarkLike;
use LaraZeus\Mark\Models\MarkRate;
use LaraZeus\Mark\Tests\Models\Markable;
use LaraZeus\Mark\Tests\Models\Marker;
use Livewire\Livewire;

afterEach(function () {
    MarkFacade::clearTypes();
});

it('renders and toggles marks in the standalone Livewire MarkComponent', function () {
    $marker = Marker::factory()->create();
    $markable = Markable::factory()->create();

    $this->actingAs($marker);

    Livewire::test(MarkComponent::class, [
        'record' => $markable,
        'type' => 'like',
        'relationship' => 'likes',
    ])
        ->assertOk()
        ->callAction('mark', arguments: ['value' => 1]);

    expect(MarkLike::query()->where('marker_id', $marker->getKey())->value('value'))->toBe('1');

    Livewire::test(MarkComponent::class, [
        'record' => $markable,
        'type' => 'rating',
        'relationship' => 'ratings',
        'colors' => [1 => 'warning', 2 => 'warning', 3 => 'warning', 4 => 'warning', 5 => 'warning'],
        'sequential' => true,
        'metadata' => ['source' => 'blade'],
    ])
        ->callAction('mark', arguments: ['value' => 5]);

    expect(MarkRate::query()->where('marker_id', $marker->getKey())->value('value'))->toBe('5')
        ->and(MarkRate::query()->where('marker_id', $marker->getKey())->value('metadata'))->toBe(['source' => 'blade']);
});

it('supports custom icons and disabled state in MarkComponent', function () {
    $marker = Marker::factory()->create();
    $markable = Markable::factory()->create();

    $this->actingAs($marker);

    Livewire::test(MarkComponent::class, [
        'record' => $markable,
        'relationship' => 'likes',
        'icons' => [1 => 'heroicon-o-heart'],
        'selectedIcons' => [1 => 'heroicon-s-heart'],
        'disabled' => true,
    ])
        ->assertOk()
        ->assertActionDisabled('mark');
});

it('renders the zeus-mark Blade component', function () {
    $marker = Marker::factory()->create();
    $markable = Markable::factory()->create();

    $this->actingAs($marker);

    $html = Blade::render('<x-zeus-mark :record="$record" type="bookmark" relationship="bookmarks" />', [
        'record' => $markable,
    ]);

    expect($html)->toContain('wire:snapshot');
});
