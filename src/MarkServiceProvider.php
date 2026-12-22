<?php

namespace LaraZeus\Mark;

use Illuminate\Support\Facades\Blade;
use LaraZeus\Mark\Facades\Mark;
use LaraZeus\Mark\Livewire\MarkComponent;
use LaraZeus\Mark\Models\MarkBookmark;
use LaraZeus\Mark\Models\MarkLike;
use LaraZeus\Mark\Models\MarkRate;
use LaraZeus\Mark\View\Components\Mark as MarkViewComponent;
use Livewire\Livewire;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class MarkServiceProvider extends PackageServiceProvider
{
    public static string $name = 'zeus-mark';

    public function configurePackage(Package $package): void
    {
        $package->name(static::$name)
            ->hasViews(static::$name)
            ->discoversMigrations();
    }

    public function packageBooted(): void
    {
        Mark::likeMorphPivotModel(MarkLike::class)
            ->bookmarkMorphPivotModel(MarkBookmark::class)
            ->ratingMorphPivotModel(MarkRate::class);

        Livewire::component('zeus-mark', MarkComponent::class);
        Blade::component('zeus-mark', MarkViewComponent::class);
    }
}
