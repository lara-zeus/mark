<?php

namespace LaraZeus\Mark;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphPivot;
use RuntimeException;
use Throwable;

class Mark
{
    protected static ?string $markerModel = null;

    protected static string $likeMorphPivotModel;

    protected static string $bookmarkMorphPivotModel;

    protected static string $ratingMorphPivotModel;

    /**
     * @var array<string, Closure>
     */
    protected static array $types = [];

    public function registerType(string $name, Closure $callback): static
    {
        static::$types[$name] = $callback;

        return $this;
    }

    public function getType(string $name): ?Closure
    {
        return static::$types[$name] ?? null;
    }

    public function hasType(string $name): bool
    {
        return array_key_exists($name, static::$types);
    }

    public function clearTypes(): static
    {
        static::$types = [];

        return $this;
    }

    public function markerModel(string $marker): static
    {
        static::$markerModel = $marker;

        return $this;
    }

    /**
     * @return class-string<Model>
     *
     * @throws Throwable
     */
    public function getMarkerModel(): string
    {
        throw_if(! static::$markerModel, new RuntimeException('Marker Model is not set.'));

        return static::$markerModel;
    }

    /**
     * @param  class-string<MorphPivot>  $model
     */
    public function likeMorphPivotModel(string $model): static
    {
        static::$likeMorphPivotModel = $model;

        return $this;
    }

    /**
     * @return class-string<MorphPivot>
     */
    public function getLikeMorphPivotModel(): string
    {
        return static::$likeMorphPivotModel;
    }

    /**
     * @param  class-string<MorphPivot>  $model
     */
    public function bookmarkMorphPivotModel(string $model): static
    {
        static::$bookmarkMorphPivotModel = $model;

        return $this;
    }

    /**
     * @return class-string<MorphPivot>
     */
    public function getBookmarkMorphPivotModel(): string
    {
        return static::$bookmarkMorphPivotModel;
    }

    /**
     * @param  class-string<MorphPivot>  $model
     */
    public function ratingMorphPivotModel(string $model): static
    {
        static::$ratingMorphPivotModel = $model;

        return $this;
    }

    /**
     * @return class-string<MorphPivot>
     */
    public function getRatingMorphPivotModel(): string
    {
        return static::$ratingMorphPivotModel;
    }
}
