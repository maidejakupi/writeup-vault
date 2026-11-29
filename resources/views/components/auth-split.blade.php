@props(['title', 'lines'])

<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="mx-auto grid max-w-5xl overflow-hidden rounded-lg border border-green-500/40 bg-gray-950/90 shadow-[0_0_40px_rgba(34,197,94,0.15)] md:grid-cols-2">

        {{-- Left: terminal with a typed welcome (hidden on phones) --}}
        <div x-data="typer(@js($lines))"
             class="hidden flex-col justify-between border-r border-green-500/30 bg-gray-950 p-8 md:flex">
            <div>
                <div class="flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full bg-red-500"></span>
                    <span class="h-3 w-3 rounded-full bg-yellow-500"></span>
                    <span class="h-3 w-3 rounded-full bg-green-500"></span>
                    <span class="ml-2 text-xs text-green-700">vault@auth: ~</span>
                </div>

                <div class="mt-6 min-h-[11rem] space-y-1 text-sm">
                    <template x-for="(line, i) in shown" :key="i">
                        <p x-text="line"
                           :class="line.startsWith('$') ? 'text-green-300' : (line.startsWith('[OK]') ? 'text-green-400' : 'text-green-600')"></p>
                    </template>
                    <p>
                        <span x-text="current" class="text-green-300"></span><span x-show="!done" class="animate-pulse">&#9608;</span>
                    </p>
                </div>
            </div>

            <ul x-show="done" x-cloak x-transition.opacity.duration.700ms class="mt-8 space-y-2 text-sm text-green-500/80">
                <li><span class="text-green-400">&#10003;</span> write and share your CTF writeups</li>
                <li><span class="text-green-400">&#10003;</span> flags stay hidden until clicked</li>
                <li><span class="text-green-400">&#10003;</span> swipe to discover and save writeups</li>
            </ul>
        </div>

        {{-- Right: the form --}}
        <div class="p-8 md:p-10">
            {{ $slot }}
        </div>
    </div>
</x-layout>
