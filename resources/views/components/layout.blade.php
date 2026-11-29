@php
    $palettePages = auth()->check()
        ? [
            ['title' => 'Browse writeups', 'meta' => 'page', 'url' => route('writeups.index')],
            ['title' => 'Discover (swipe)', 'meta' => 'page', 'url' => route('discover')],
            ['title' => 'Dashboard', 'meta' => 'page', 'url' => route('dashboard')],
            ['title' => 'New writeup', 'meta' => 'page', 'url' => route('writeups.create')],
            ['title' => 'Profile', 'meta' => 'page', 'url' => route('profile.edit')],
        ]
        : [
            ['title' => 'Browse writeups', 'meta' => 'page', 'url' => route('writeups.index')],
            ['title' => 'Login', 'meta' => 'page', 'url' => route('login')],
            ['title' => 'Register', 'meta' => 'page', 'url' => route('register')],
        ];
@endphp
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Writeup Vault' }}</title>
    <style>[x-cloak] { display: none !important; }</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-950 text-green-400 font-mono min-h-screen flex flex-col">
<x-matrix-rain />

<header x-data="{ open: false }" class="relative z-10 border-b border-green-500/30 bg-gray-950/80 backdrop-blur">
    <nav class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
        <a href="{{ route('writeups.index') }}" class="text-xl font-bold">
            <span class="text-green-600">root@vault:~$</span> writeups<span class="animate-pulse">_</span>
        </a>

        <div class="hidden md:flex items-center gap-4">
            {{-- Opens the command palette --}}
            <button type="button" @click="$dispatch('open-palette')"
                    class="flex items-center gap-2 rounded border border-green-500/40 px-3 py-1 text-xs text-green-700 transition hover:border-green-400 hover:text-green-400">
                search <kbd class="rounded border border-green-500/40 px-1">Ctrl K</kbd>
            </button>

            <x-nav-links class="flex items-center gap-4 text-sm" />
        </div>

        {{-- Mobile menu button --}}
        <button type="button" @click="open = !open" aria-label="Toggle menu"
                class="md:hidden border border-green-500/50 rounded px-3 py-1 text-lg">
            <span x-show="!open">&#9776;</span>
            <span x-show="open" x-cloak>&times;</span>
        </button>
    </nav>

    {{-- Mobile links --}}
    <div x-show="open" x-cloak x-transition class="md:hidden border-t border-green-500/30 px-4 py-4">
        <x-nav-links class="flex flex-col gap-3 text-sm" />
    </div>
</header>

<main class="relative z-10 flex-1 w-full max-w-6xl mx-auto px-4 py-8">
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show"
             class="mb-6 flex items-center justify-between border border-green-500 bg-green-950 rounded p-4">
            <span>{{ session('success') }}</span>
            <button @click="show = false" class="ml-4 text-green-300 hover:text-white">&times;</button>
        </div>
    @endif

    {{ $slot }}
</main>

<footer class="relative z-10 border-t border-green-500/30 bg-gray-950/80">
    <div class="max-w-6xl mx-auto px-4 py-6 flex flex-col sm:flex-row justify-between gap-2 text-xs text-green-700">
        <p>&copy; {{ date('Y') }} Writeup Vault &middot; built with Laravel</p>
        <p>// share what you learned, hide the flags</p>
    </div>
</footer>

{{-- Command palette (Ctrl+K) --}}
<div x-data="palette({ pages: @js($palettePages), searchUrl: '{{ route('search') }}' })"
     @keydown.window.ctrl.k.prevent="toggle()"
     @keydown.window.meta.k.prevent="toggle()"
     @keydown.escape.window="close()"
     @open-palette.window="show()"
     x-show="open" x-cloak
     class="fixed inset-0 z-[60] flex items-start justify-center bg-black/70 px-4 pt-24 backdrop-blur-sm"
     @click.self="close()">

    <div class="w-full max-w-xl overflow-hidden rounded-lg border border-green-500/50 bg-gray-950 shadow-[0_0_40px_rgba(34,197,94,0.25)]">
        <div class="flex items-center gap-2 border-b border-green-500/30 px-4 py-3">
            <span class="text-green-600">$</span>
            <input x-ref="input" x-model="query" @input="search()"
                   @keydown.arrow-down.prevent="move(1)"
                   @keydown.arrow-up.prevent="move(-1)"
                   @keydown.enter.prevent="go()"
                   type="text" placeholder="search writeups or jump to a page..."
                   class="w-full bg-transparent text-green-300 placeholder-green-800 focus:outline-none">
        </div>

        <ul class="max-h-80 overflow-y-auto py-2">
            <template x-for="(item, i) in items" :key="item.url">
                <li>
                    <a :href="item.url" @mouseenter="active = i"
                       :class="active === i ? 'bg-green-500/20 text-green-200' : 'text-green-500'"
                       class="flex items-center justify-between px-4 py-2 text-sm">
                        <span x-text="item.title" class="truncate"></span>
                        <span x-text="item.meta" class="ml-4 shrink-0 text-xs text-green-700"></span>
                    </a>
                </li>
            </template>

            <li x-show="items.length === 0" class="px-4 py-3 text-sm text-green-700">
                No results.
            </li>
        </ul>

        <div class="flex gap-4 border-t border-green-500/30 px-4 py-2 text-xs text-green-700">
            <span>&uarr;&darr; move</span>
            <span>enter open</span>
            <span>esc close</span>
        </div>
    </div>
</div>
</body>
</html>
