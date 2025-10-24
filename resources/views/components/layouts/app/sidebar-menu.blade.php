<flux:navlist variant="outline" class="space-y-2">
    <flux:navlist.group :heading="__('Platform')" class="grid">
        <flux:navlist.item icon="fas fa-home" :href="route('dashboard')" :current="request()->routeIs('dashboard')"
            wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
    </flux:navlist.group>

    <flux:navlist.group :heading="__('Setup')" class="grid">
        <div x-data="{ open: {{ request()->routeIs('setup.*') ? 'true' : 'false' }} }" class="space-y-1">
            {{-- Parent Menu --}}
            <button @click="open = !open" type="button"
                class="{{ request()->routeIs('setup.*') ? 'bg-zinc-100 dark:bg-zinc-800 text-zinc-900 dark:text-white' : 'text-zinc-700 dark:text-zinc-300' }} flex w-full items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition hover:bg-zinc-100 dark:hover:bg-zinc-800">
                <div class="flex items-center gap-2">
                    <i class="fas fa-cogs fa-fw"></i>
                    <span>{{ __('Setup') }}</span>
                </div>
                <flux:icon.chevron-down class="size-4 transition-transform" ::class="open ? 'rotate-180' : ''" />
            </button>

            {{-- Children Menu --}}
            <div x-show="open" x-collapse>
                <flux:navlist.item icon="fas fa-users" href="#" :current="request()->routeIs('setup.users.*')">
                    {{ __('Users Management') }}
                </flux:navlist.item>
            </div>
        </div>
    </flux:navlist.group>
</flux:navlist>
