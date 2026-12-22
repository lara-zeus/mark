---
title: Customization
weight: 5
---

## Custom Models

If you want to use a custom pivot model for markable relationships, simply create your own model that uses the Mark trait. Then, register it in your AppServiceProvider:

```PHP
use LaraZeus\Mark\Facades\Mark;

Mark::likeMorphPivotModel(YourOwnLikeMorphPivotClass::class) // [tl! focus]
```

## Custom Mark Types

Register reusable custom mark types once (for example in `AppServiceProvider::boot()`):

```PHP
use LaraZeus\Mark\Facades\Mark;

Mark::registerType('upvote', function ($mark) {
    $mark
        ->icons([1 => 'heroicon-o-arrow-up'])
        ->selectedIcons([1 => 'heroicon-s-arrow-up'])
        ->colors([1 => 'success']);
});
```

Registered types can then be used anywhere with `->type('upvote')` (Forms, Actions, Table Columns, Infolist Entries) or `type="upvote"` on `<x-zeus-mark>`.
