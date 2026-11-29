<x-layout>
    <x-slot:title>{{ $user->name }}</x-slot:title>

    <a href="{{ route('writeups.index') }}" class="text-sm text-cyan-400 hover:underline">&larr; cd ..</a>

    <section class="mt-4 rounded-lg border border-green-500/30 bg-gray-900/80 p-8">
        <div class="flex flex-col gap-6 md:flex-row md:items-center">
            <span class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full border-2 border-green-500 text-3xl font-bold text-green-300">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </span>

            <div>
                <p class="text-sm text-green-700">$ whoami</p>
                <h1 class="text-3xl font-bold text-green-300">{{ $user->name }}</h1>
                <p class="mt-1 text-sm text-green-700">member since {{ $user->created_at->format('M Y') }}</p>
            </div>
        </div>

        <div class="mt-8 grid gap-8 md:grid-cols-2">
            <div class="grid grid-cols-2 gap-4 text-center">
                <div class="rounded border border-green-500/30 p-4">
                    <p class="text-3xl font-bold text-green-300">{{ $writeups->total() }}</p>
                    <p class="text-xs text-green-700">writeups</p>
                </div>
                <div class="rounded border border-green-500/30 p-4">
                    <p class="text-3xl font-bold text-green-300">{{ $byCategory->count() }}</p>
                    <p class="text-xs text-green-700">categories</p>
                </div>
            </div>

            <div class="space-y-3">
                <p class="text-sm text-green-700">// writeups per category</p>

                @forelse ($byCategory as $row)
                    <div>
                        <div class="flex justify-between text-xs">
                            <span>{{ $row->category }}</span>
                            <span class="text-green-700">{{ $row->total }}</span>
                        </div>
                        <div class="mt-1 h-2 rounded bg-green-950">
                            <div class="h-2 rounded bg-green-500"
                                 style="width: {{ ($row->total / $byCategory->max('total')) * 100 }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-green-700">No writeups yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    <h2 class="mt-10 mb-6 text-2xl font-bold">// writeups by {{ $user->name }}</h2>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($writeups as $writeup)
            <x-writeup-card :writeup="$writeup" />
        @empty
            <p class="text-green-700 md:col-span-3">Nothing published yet.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $writeups->links() }}
    </div>
</x-layout>
