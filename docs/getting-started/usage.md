---
title: Usage
weight: 3
---

# Filament

## Form Field

to use @zeus Mark in your forms:

```PHP
use LaraZeus\Mark\Forms\Components\Mark;
use App\Models\Like;

Mark::make('like') // [tl! focus]
```

and you can chain any other method as in filament default components:

```PHP
Mark::make('like')
    ->label('Like it')
    ->columnFullSpan()
    // ...
```

## Mark Type:

to set the marker type:

```PHP
Mark::make('like')
    ->like() // [tl! focus]
    ->bookmark() // [tl! focus]
    ->rating() // [tl! focus]
```

## custom mark

```PHP
Mark::make('like')
    ->icons([ // [tl! focus]
        true => 'heroicon-o-hand-thumb-up', // [tl! focus]
        false => 'heroicon-o-hand-thumb-down', // [tl! focus]
    ]) // [tl! focus]
    ->selectedIcons([ // [tl! focus]
        true => 'heroicon-s-hand-thumb-up', // [tl! focus]
        false => 'heroicon-s-hand-thumb-down', // [tl! focus]
    ]) // [tl! focus]
```

## Set The Relationships

```php
Mark::make('like')
    // default uses component name
    ->relationship() // [tl! focus]
    // or custom relation name
    ->relationship(name: 'like') // [tl! focus]
```

## Set Custom Metadata

```php
Mark::make('like')
    ->relationship(metadata: fn($record) => ['name' => $record->name]) // [tl! focus]
```

## Actions (Forms, Tables, Infolists & Standalone)

Use `MarkAction` for one-click mark actions anywhere Filament Actions are supported:

```php
use LaraZeus\Mark\Actions\MarkAction;

MarkAction::make('bookmarks')
    ->bookmark()
    ->relationship('bookmarks');

MarkAction::make('ratings')
    ->rating()
    ->relationship('ratings', metadata: fn ($record) => ['source' => 'action']);
```

Or use `MarkActionGroup` when you want each option as an individual `Action` inside a Filament `buttonGroup()`:

```php
use LaraZeus\Mark\Actions\MarkActionGroup;

MarkActionGroup::for('likes')
    ->like()
    ->colors([
        1 => 'success',
        0 => 'danger',
    ])
    ->relationship('likes');
```

## Table Columns

### Interactive Mark Column

```php
use LaraZeus\Mark\Tables\Columns\MarkColumn;

MarkColumn::make('ratings')
    ->rating()
    ->relationship('ratings');
```

### Mark Count Column

`MarkCountColumn` extends Filament's `TextColumn`, disables search by default, automatically calls `->counts(...)` on the relationship, and applies the preset's icon and color:

```php
use LaraZeus\Mark\Tables\Columns\MarkCountColumn;

MarkCountColumn::make('bookmarks')
    ->bookmark();

// Or with custom relationship / _count suffix:
MarkCountColumn::make('bookmarks_count')
    ->bookmark()
    ->relationship('bookmarks');
```

### Mark Table Filter

Filter records marked or unmarked by the current authenticated user:

```php
use LaraZeus\Mark\Tables\Filters\MarkFilter;

MarkFilter::make('bookmarks');

// Or filter a specific mark value (e.g. likes vs dislikes):
MarkFilter::make('liked')
    ->relationship('likes')
    ->value(1);
```

## Infolist Entry

```php
use LaraZeus\Mark\Infolists\Components\MarkEntry;

MarkEntry::make('ratings')
    ->rating()
    ->relationship('ratings')
    ->interactive(); // optional: allows toggling directly from the entry
```

## Blade & Livewire Component

Use `<x-zeus-mark>` in any Blade view (including outside Filament panels):

```blade
<x-zeus-mark :record="$post" type="like" relationship="likes" />

<x-zeus-mark :record="$post" type="bookmark" relationship="bookmarks" />

<x-zeus-mark
    :record="$post"
    type="upvote"
    relationship="upvotes"
    :colors="[1 => 'success']"
    :metadata="['source' => 'blade']"
/>
```
