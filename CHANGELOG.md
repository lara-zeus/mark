# Changelog

All notable changes to `mark` will be documented in this file.

## 4.0.0 - 2026-12-22

### What's Changed

* chore(deps-dev): bump larastan/larastan from 3.9.6 to 3.15.0 by @dependabot\[bot\] in https://github.com/lara-zeus/mark/pull/73
* chore(deps): bump spatie/laravel-package-tools from 1.93.0 to 1.93.3 by @dependabot\[bot\] in https://github.com/lara-zeus/mark/pull/72
* chore(deps-dev): bump phpstan/phpstan-phpunit from 2.0.16 to 2.1.6 by @dependabot\[bot\] in https://github.com/lara-zeus/mark/pull/71
* chore(deps-dev): bump laravel/pint from 1.29.0 to 1.32.3 by @dependabot\[bot\] in https://github.com/lara-zeus/mark/pull/69
* chore: switch dependabot-auto-merge to pull_request trigger by @atmonshi in https://github.com/lara-zeus/mark/pull/81
* chore(deps): bump stefanzweifel/git-auto-commit-action from 7.2.1 to 7.3.1 by @dependabot\[bot\] in https://github.com/lara-zeus/mark/pull/80
* chore(deps-dev): bump nunomaduro/collision from 8.9.3 to 8.9.6 by @dependabot\[bot\] in https://github.com/lara-zeus/mark/pull/78
* chore(deps): bump filament/filament from 5.5.1 to 5.12.4 by @dependabot\[bot\] in https://github.com/lara-zeus/mark/pull/77
* chore(deps-dev): bump phpstan/phpstan-deprecation-rules from 2.0.4 to 2.0.7 by @dependabot\[bot\] in https://github.com/lara-zeus/mark/pull/76
* chore(deps-dev): bump phpstan/extension-installer from 1.4.3 to 1.4.4 by @dependabot\[bot\] in https://github.com/lara-zeus/mark/pull/75
* chore(deps-dev): bump phpstan/phpstan-phpunit from 2.1.6 to 2.1.7 by @dependabot\[bot\] in https://github.com/lara-zeus/mark/pull/74
* chore(deps): bump stefanzweifel/changelog-updater-action from 1.13.3 to 1.13.4 by @dependabot\[bot\] in https://github.com/lara-zeus/mark/pull/79
* feat: v4.x Actions, Blade Component, Table Columns/Filter, Infolist Entry & Custom Types by @atmonshi in https://github.com/lara-zeus/mark/pull/82

### v4.0.0

#### What's New

- **One-Click Mark Actions (#22)**: Added `MarkAction` and `MarkActionGroup` for Forms, Tables, Infolists, and standalone Livewire components — single-icon marks toggle in one click, and multi-icon marks render inline one-click icon buttons (no modal).
- **Blade & Livewire Component (#21)**: Added `<x-zeus-mark>` Blade component and `zeus-mark` Livewire component for marking anywhere in Blade views.
- **Table Column & Infolist Entry**: Added `MarkColumn` (editable inline table column) and `MarkEntry` (infolist entry).
- **Reusable Custom Mark Types**: Added `Mark::registerType()` and `->type()` to define custom mark types once and reuse them across Forms, Actions, Table Columns, Infolist Entries, and Blade.

#### Breaking Changes

- **Shared Concerns Namespace**: Moved `LaraZeus\Mark\Forms\Concerns\HasColors` and `LaraZeus\Mark\Forms\Concerns\HasSelectableIcons` to `LaraZeus\Mark\Concerns\HasColors` and `LaraZeus\Mark\Concerns\HasSelectableIcons`.
- **`HasColors` Method Names**: Renamed `getColor()` and `getColors()` to `getMarkColor()` and `getMarkColors()` to avoid collisions with Filament's `HasColor`.
- **View Override**: If you published `resources/views/forms/components/mark.blade.php`, update `$getColor($key)` to `$field->getMarkColor($key)`.

**Full Changelog**: https://github.com/lara-zeus/mark/compare/3.1.3...4.0.0

## 3.1.3 - 2026-12-09

### What's Changed

* chore: configure dependabot for composer by @atmonshi in https://github.com/lara-zeus/mark/pull/68

**Full Changelog**: https://github.com/lara-zeus/mark/compare/3.1.2...3.1.3

## 3.1.2 - 2026-11-29

### What's Changed

* chore(deps): bump aglipanci/laravel-pint-action from 2.5 to 2.6 by @dependabot\[bot\] in https://github.com/lara-zeus/mark/pull/62
* chore(deps): bump ramsey/composer-install from 3.2.1 to 4.0.0 by @dependabot\[bot\] in https://github.com/lara-zeus/mark/pull/66
* chore(deps): bump stefanzweifel/git-auto-commit-action from 6.0.1 to 7.2.1 by @dependabot\[bot\] in https://github.com/lara-zeus/mark/pull/65
* chore(deps): bump dependabot/fetch-metadata from 2.4.0 to 3.1.0 by @dependabot\[bot\] in https://github.com/lara-zeus/mark/pull/64
* chore(deps): bump actions/checkout from 4.4.0 to 7.0.1 by @dependabot\[bot\] in https://github.com/lara-zeus/mark/pull/63
* fix: remove Blade directives from inside icon-button component tags by @atmonshi in https://github.com/lara-zeus/mark/pull/67

**Full Changelog**: https://github.com/lara-zeus/mark/compare/3.1.1...3.1.2

## 3.1.1 - 2026-11-26

### What's Changed

* chore: improve Plumb score checks by @atmonshi in https://github.com/lara-zeus/mark/pull/61

**Full Changelog**: https://github.com/lara-zeus/mark/compare/3.1.0...3.1.1

## 3.1.0 - 2026-11-26

### What's Changed

* feat: add Laravel Boost guidelines and agent skill by @atmonshi in https://github.com/lara-zeus/mark/pull/60

**Full Changelog**: https://github.com/lara-zeus/mark/compare/3.0...3.1.0

## 3.0 - 2026-11-22

### What's Changed

* doc: add other indicators by @Abdulmajeed-Jamaan in https://github.com/lara-zeus/mark/pull/44
* chore(deps): bump stefanzweifel/git-auto-commit-action from 5 to 6 by @dependabot\[bot\] in https://github.com/lara-zeus/mark/pull/48
* fix: Filament v5 form component, docs, and CI updates by @atmonshi in https://github.com/lara-zeus/mark/pull/59

**Full Changelog**: https://github.com/lara-zeus/mark/compare/1.2.0...3.0

## 1.2.0 - 2025-05-19

### What's Changed

* test: add tests for relations by @Abdulmajeed-Jamaan in https://github.com/lara-zeus/mark/pull/41
* test: add indicators tests by @Abdulmajeed-Jamaan in https://github.com/lara-zeus/mark/pull/42
* feat(like): add missing indicators by @Abdulmajeed-Jamaan in https://github.com/lara-zeus/mark/pull/43

**Full Changelog**: https://github.com/lara-zeus/mark/compare/1.1.1...1.2.0

## 1.1.1 - 2025-05-16

### What's Changed

* Update docs by @atmonshi in https://github.com/lara-zeus/mark/pull/37

**Full Changelog**: https://github.com/lara-zeus/mark/compare/1.1.0...1.1.1

## 1.1.0 - 2025-05-16

### What's Changed

* update pint config by @atmonshi in https://github.com/lara-zeus/mark/pull/30
* Bump dependabot/fetch-metadata from 2.3.0 to 2.4.0 by @dependabot in https://github.com/lara-zeus/mark/pull/33
* refactor(Model Traits): restructure model traits by @Abdulmajeed-Jamaan in https://github.com/lara-zeus/mark/pull/34
* feat(scopes): add local scopes by @Abdulmajeed-Jamaan in https://github.com/lara-zeus/mark/pull/35
* update docs by @atmonshi in https://github.com/lara-zeus/mark/pull/36

**Full Changelog**: https://github.com/lara-zeus/mark/compare/1.0.2...1.1.0

## 1.0.0 - 202X-XX-XX

- initial release
