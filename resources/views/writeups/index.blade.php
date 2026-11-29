<x-layout>
    <x-slot:title>All Writeups</x-slot:title>

    {{-- Hero and leaderboard: only on the clean home page, not when filtering or paging --}}
    @unless (request()->hasAny(['search', 'category', 'difficulty', 'platform', 'page']))
        <section class="mb-10 grid items-center gap-8 lg:grid-cols-2">
            <div>
                <p class="text-green-700 text-sm">$ cat README.txt</p>
                <h1 class="mt-2 text-3xl md:text-5xl font-bold text-green-300">
                    Your CTF writeups,<br>in one vault<span class="animate-pulse">_</span>
                </h1>
                <p class="mt-4 max-w-xl text-green-500/80">
                    Share how you solved challenges on TryHackMe, HackTheBox and more.
                    Browse writeups from other hackers, and keep your own notes in one place.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    @guest
                        <a href="{{ route('register') }}"
                           class="border border-green-500 rounded px-5 py-2 text-sm hover:bg-green-500 hover:text-gray-950 transition">
                            Join the vault
                        </a>
                    @endguest
                    @auth
                        <a href="{{ route('writeups.create') }}"
                           class="border border-green-500 rounded px-5 py-2 text-sm hover:bg-green-500 hover:text-gray-950 transition">
                            + new writeup
                        </a>
                    @endauth
                </div>

                <div class="mt-8 grid grid-cols-3 gap-4 max-w-md text-center">
                    <div class="border border-green-500/30 bg-gray-900/80 rounded p-3">
                        <p class="text-2xl font-bold text-green-300">{{ $stats['writeups'] }}</p>
                        <p class="text-xs text-green-700">writeups</p>
                    </div>
                    <div class="border border-green-500/30 bg-gray-900/80 rounded p-3">
                        <p class="text-2xl font-bold text-green-300">{{ $stats['authors'] }}</p>
                        <p class="text-xs text-green-700">hackers</p>
                    </div>
                    <div class="border border-green-500/30 bg-gray-900/80 rounded p-3">
                        <p class="text-2xl font-bold text-green-300">{{ $stats['categories'] }}</p>
                        <p class="text-xs text-green-700">categories</p>
                    </div>
                </div>
            </div>

            {{-- Fake terminal that types commands --}}
            <div x-data="terminal"
                 class="rounded-lg border border-green-500/40 bg-gray-950/90 shadow-[0_0_30px_rgba(34,197,94,0.15)]">
                <div class="flex items-center gap-2 border-b border-green-500/30 px-4 py-2">
                    <span class="h-3 w-3 rounded-full bg-red-500"></span>
                    <span class="h-3 w-3 rounded-full bg-yellow-500"></span>
                    <span class="h-3 w-3 rounded-full bg-green-500"></span>
                    <span class="ml-2 text-xs text-green-700">hacker@vault: ~</span>
                </div>

                <div class="h-64 overflow-hidden p-4 text-sm">
                    <template x-for="(line, i) in shown" :key="i">
                        <p x-text="line" :class="line.startsWith('$') ? 'text-green-300' : 'text-green-600'"></p>
                    </template>
                    <p>
                        <span x-text="current" class="text-green-300"></span><span class="animate-pulse">&#9608;</span>
                    </p>
                </div>
            </div>
        </section>

        {{-- Top hackers leaderboard --}}
        <section class="mb-10 rounded-lg border border-green-500/30 bg-gray-900/80 p-6">
            <h2 class="text-xl font-bold text-green-300">// top hackers</h2>

            <ol class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ($topHackers as $i => $hacker)
                    <li>
                        <a href="{{ route('hackers.show', $hacker) }}"
                           class="glow-card flex items-center gap-3 rounded border border-green-500/30 p-3 hover:border-green-400">
                            <span class="text-green-700">#{{ $i + 1 }}</span>
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-green-500/50">
                {{ strtoupper(substr($hacker->name, 0, 1)) }}
            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm text-green-300">{{ $hacker->name }}</p>
                                <p class="text-xs text-green-700">{{ $hacker->writeups_count }} writeups</p>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ol>
        </section>
    @endunless

    <h2 class="text-3xl font-bold mb-6">All Writeups</h2>

    <form method="GET" action="{{ route('writeups.index') }}"
          class="mb-8 grid gap-3 md:grid-cols-5">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="search title..."
               class="md:col-span-2 bg-gray-900 border border-green-500/40 rounded px-3 py-2 focus:outline-none focus:border-green-400">

        <select name="category"
                class="bg-gray-900 border border-green-500/40 rounded px-3 py-2 focus:outline-none focus:border-green-400">
            <option value="">All categories</option>
            @foreach (\App\Models\Writeup::CATEGORIES as $category)
                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
            @endforeach
        </select>

        <select name="difficulty"
                class="bg-gray-900 border border-green-500/40 rounded px-3 py-2 focus:outline-none focus:border-green-400">
            <option value="">All difficulties</option>
            @foreach (\App\Models\Writeup::DIFFICULTIES as $difficulty)
                <option value="{{ $difficulty }}" @selected(request('difficulty') === $difficulty)>{{ $difficulty }}</option>
            @endforeach
        </select>

        <select name="platform"
                class="bg-gray-900 border border-green-500/40 rounded px-3 py-2 focus:outline-none focus:border-green-400">
            <option value="">All platforms</option>
            @foreach (\App\Models\Writeup::PLATFORMS as $platform)
                <option value="{{ $platform }}" @selected(request('platform') === $platform)>{{ $platform }}</option>
            @endforeach
        </select>

        <div class="md:col-span-5 flex gap-3">
            <button type="submit"
                    class="border border-green-500 rounded px-5 py-2 text-sm hover:bg-green-500 hover:text-gray-950 transition">
                Filter
            </button>
            <a href="{{ route('writeups.index') }}"
               class="border border-green-900 text-green-700 rounded px-5 py-2 text-sm hover:text-green-400 transition">
                Reset
            </a>
        </div>
    </form>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($writeups as $writeup)
            <x-writeup-card :writeup="$writeup" />
        @empty
            <p class="text-green-700 md:col-span-3">No writeups match your filters.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $writeups->links() }}
    </div>
</x-layout>
