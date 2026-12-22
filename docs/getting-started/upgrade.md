---
title: Upgrade Guide
weight: 97
---

## Upgrading from 3.x to 4.x

### Breaking Changes

#### 1. Shared Concerns Namespace

`HasColors` and `HasSelectableIcons` have been moved from `LaraZeus\Mark\Forms\Concerns` to `LaraZeus\Mark\Concerns` so they can be shared across Form fields, Actions, Table columns, and Infolist entries:

- `LaraZeus\Mark\Forms\Concerns\HasColors` → `LaraZeus\Mark\Concerns\HasColors`
- `LaraZeus\Mark\Forms\Concerns\HasSelectableIcons` → `LaraZeus\Mark\Concerns\HasSelectableIcons`

#### 2. `HasColors` Method Names

To avoid method collisions with Filament's `HasColor::getColor()` on `Action`, `ActionGroup`, `Column`, and `Entry`:

- `getColor(mixed $value)` → `getMarkColor(mixed $value)`
- `getColors()` → `getMarkColors()`

The fluent setter `->colors(...)` remains unchanged.

#### 3. Custom View Overrides

If you published or customized `resources/views/forms/components/mark.blade.php`, update `$getColor($key)` calls to `$field->getMarkColor($key)`.
