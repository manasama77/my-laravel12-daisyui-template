# Custom Navlist Item Component

## Overview

Custom Blade component yang mendukung **Font Awesome** dan **Heroicons** untuk menu navigasi.

Location: `resources/views/components/navlist-item.blade.php`

## Usage

### Font Awesome Icons

```blade
<x-navlist-item
    icon="fas fa-home"
    icon-type="fontawesome"
    :href="route('dashboard')"
    :current="request()->routeIs('dashboard')"
    wire:navigate>
    Dashboard
</x-navlist-item>
```

### Heroicons (Default)

```blade
<x-navlist-item
    icon="home"
    :href="route('dashboard')"
    :current="request()->routeIs('dashboard')"
    wire:navigate>
    Dashboard
</x-navlist-item>
```

## Props

| Prop            | Type   | Default    | Description                                  |
| --------------- | ------ | ---------- | -------------------------------------------- |
| `icon`          | string | null       | Icon class (FA) atau nama (Heroicon)         |
| `icon-type`     | string | 'heroicon' | 'fontawesome' atau 'heroicon'                |
| `icon-variant`  | string | 'outline'  | Heroicon variant: 'outline', 'solid', 'mini' |
| `icon-trailing` | string | null       | Trailing icon                                |
| `badge`         | string | null       | Badge text                                   |
| `badge-color`   | string | null       | Badge color                                  |
| `current`       | bool   | false      | Active state                                 |
| `href`          | string | '#'        | Link URL                                     |

## Font Awesome Icon Examples

### Solid Icons

```blade
<x-navlist-item icon="fas fa-home" icon-type="fontawesome">Home</x-navlist-item>
<x-navlist-item icon="fas fa-users" icon-type="fontawesome">Users</x-navlist-item>
<x-navlist-item icon="fas fa-cog" icon-type="fontawesome">Settings</x-navlist-item>
<x-navlist-item icon="fas fa-chart-bar" icon-type="fontawesome">Reports</x-navlist-item>
```

### Regular Icons

```blade
<x-navlist-item icon="far fa-file" icon-type="fontawesome">Files</x-navlist-item>
<x-navlist-item icon="far fa-folder" icon-type="fontawesome">Folders</x-navlist-item>
```

### Brands Icons

```blade
<x-navlist-item icon="fab fa-github" icon-type="fontawesome">GitHub</x-navlist-item>
<x-navlist-item icon="fab fa-laravel" icon-type="fontawesome">Laravel</x-navlist-item>
```

## With Badge

```blade
<x-navlist-item
    icon="fas fa-bell"
    icon-type="fontawesome"
    badge="5"
    badge-color="red"
    href="#">
    Notifications
</x-navlist-item>
```

## With Trailing Icon

```blade
<x-navlist-item
    icon="fas fa-folder"
    icon-type="fontawesome"
    icon-trailing="fas fa-chevron-right"
    href="#">
    Projects
</x-navlist-item>
```

## Active/Current State

```blade
<x-navlist-item
    icon="fas fa-home"
    icon-type="fontawesome"
    :current="request()->routeIs('dashboard')"
    :href="route('dashboard')">
    Dashboard
</x-navlist-item>
```

## Complete Example

```blade
<flux:navlist variant="outline">
    <flux:navlist.group :heading="__('Main')" class="grid">
        <x-navlist-item
            icon="fas fa-home"
            icon-type="fontawesome"
            :href="route('dashboard')"
            :current="request()->routeIs('dashboard')"
            wire:navigate>
            {{ __('Dashboard') }}
        </x-navlist-item>

        <x-navlist-item
            icon="fas fa-chart-line"
            icon-type="fontawesome"
            :href="route('analytics')"
            wire:navigate>
            {{ __('Analytics') }}
        </x-navlist-item>
    </flux:navlist.group>

    <flux:navlist.group :heading="__('Settings')" class="grid">
        <x-navlist-item
            icon="fas fa-users"
            icon-type="fontawesome"
            :href="route('users.index')"
            badge="12"
            badge-color="blue"
            wire:navigate>
            {{ __('Users') }}
        </x-navlist-item>

        <x-navlist-item
            icon="fas fa-cog"
            icon-type="fontawesome"
            :href="route('settings')"
            wire:navigate>
            {{ __('Settings') }}
        </x-navlist-item>
    </flux:navlist.group>
</flux:navlist>
```

## Dropdown Menu Example

```blade
<div x-data="{ open: false }" class="space-y-1">
    {{-- Parent Menu --}}
    <button @click="open = !open" type="button"
        class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800">
        <div class="flex items-center gap-3">
            <i class="fas fa-cogs fa-fw"></i>
            <span>{{ __('Setup') }}</span>
        </div>
        <flux:icon.chevron-down class="size-4 transition-transform" ::class="open ? 'rotate-180' : ''" />
    </button>

    {{-- Children Menu --}}
    <div x-show="open" x-collapse class="ml-7 space-y-1">
        <x-navlist-item
            icon="fas fa-users"
            icon-type="fontawesome"
            href="#"
            wire:navigate>
            {{ __('User Management') }}
        </x-navlist-item>

        <x-navlist-item
            icon="fas fa-shield-alt"
            icon-type="fontawesome"
            href="#"
            wire:navigate>
            {{ __('Roles & Permissions') }}
        </x-navlist-item>
    </div>
</div>
```

## Font Awesome Classes

Font Awesome 7 supports:

- `fas` - Solid icons
- `far` - Regular icons
- `fal` - Light icons
- `fat` - Thin icons
- `fad` - Duotone icons
- `fab` - Brand icons

Always include `fa-fw` class for fixed-width icons to ensure consistent alignment.

## Styling

Component automatically applies:

- ✅ Dark mode support
- ✅ Hover effects
- ✅ Active/current state styling
- ✅ Consistent spacing and sizing
- ✅ Fixed-width icons (`fa-fw`)
- ✅ Smooth transitions

## Compatibility

- ✅ Works with Livewire navigation (`wire:navigate`)
- ✅ Compatible with Flux UI theme
- ✅ Responsive design
- ✅ Alpine.js integration
- ✅ Both Font Awesome and Heroicons support
