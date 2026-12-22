<?php

use LaraZeus\Mark\Models\MarkBookmark;
use LaraZeus\Mark\Models\MarkLike;
use LaraZeus\Mark\Models\MarkRate;
use LaraZeus\Mark\Tests\Models\Markable;
use LaraZeus\Mark\Tests\Models\Marker;

it('performs bookmark actions from both Markable and Marker', function () {
    $marker = Marker::factory()->create();
    $markable = Markable::factory()->create();

    $markable->bookmarkBy($marker, ['source' => 'markable']);
    expect(MarkBookmark::query()->where('marker_id', $marker->getKey())->value('metadata'))
        ->toBe(['source' => 'markable']);

    $markable->unmarkBookmark($marker);
    expect(MarkBookmark::query()->count())->toBe(0);

    $marker->bookmark($markable, ['source' => 'marker']);
    expect(MarkBookmark::query()->where('marker_id', $marker->getKey())->value('metadata'))
        ->toBe(['source' => 'marker']);

    $marker->unmarkBookmark($markable);
    expect(MarkBookmark::query()->count())->toBe(0);
});

it('performs like and dislike actions from both Markable and Marker', function () {
    $marker = Marker::factory()->create();
    $markable = Markable::factory()->create();

    $markable->likeBy($marker, ['source' => 'like']);
    expect(MarkLike::query()->where('marker_id', $marker->getKey())->value('value'))->toBe('1');

    $markable->dislikeBy($marker);
    expect(MarkLike::query()->where('marker_id', $marker->getKey())->value('value'))->toBe('0');

    $markable->unmarkLike($marker);
    expect(MarkLike::query()->count())->toBe(0);

    $marker->like($markable, ['source' => 'marker-like']);
    expect(MarkLike::query()->where('marker_id', $marker->getKey())->value('value'))->toBe('1');

    $marker->dislike($markable);
    expect(MarkLike::query()->where('marker_id', $marker->getKey())->value('value'))->toBe('0');

    $marker->unmarkLike($markable);
    expect(MarkLike::query()->count())->toBe(0);
});

it('performs rating actions from both Markable and Marker', function () {
    $marker = Marker::factory()->create();
    $markable = Markable::factory()->create();

    $markable->rateBy($marker, 4, ['source' => 'markable']);
    expect(MarkRate::query()->where('marker_id', $marker->getKey())->value('value'))->toBe('4')
        ->and(MarkRate::query()->where('marker_id', $marker->getKey())->value('metadata'))->toBe(['source' => 'markable']);

    $markable->unmarkRating($marker);
    expect(MarkRate::query()->count())->toBe(0);

    $marker->rate($markable, 5, ['source' => 'marker']);
    expect(MarkRate::query()->where('marker_id', $marker->getKey())->value('value'))->toBe('5')
        ->and(MarkRate::query()->where('marker_id', $marker->getKey())->value('metadata'))->toBe(['source' => 'marker']);

    $marker->unmarkRating($markable);
    expect(MarkRate::query()->count())->toBe(0);
});
