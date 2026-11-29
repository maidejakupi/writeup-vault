@props(['code', 'title', 'command', 'message'])

<x-layout>
    <x-slot:title>{{ $code }} {{ $title }}</x-slot:title>

    <div class="max-w-2xl mx-auto mt-10 rounded-lg border border-green-500/40 bg-gray-950/90 shadow-[0_0_30px_rgba(34,197,94,0.15)]">
        <div class="flex items-center gap-2 border-b border-green-500/30 px-4 py-2">
            <span class="h-3 w-3 rounded-full bg-red-500"></span>
            <span class="h-3 w-3 rounded-full bg-yellow-500"></span>
            <span class="h-3 w-3 rounded-full bg-green-500"></span>
            <span class="ml-2 text-xs text-green-700">hacker@vault: ~</span>
        </div>

        <div class="space-y-2 p-6 text-sm">
            <p class="text-green-300">$ {{ $command }}</p>
            <p class="text-4xl font-bold text-red-400">{{ $code }}</p>
            <p class="text-red-400">{{ $title }}</p>
            <p class="text-green-600">{{ $message }}</p>

            <p class="pt-4">
                <span class="text-green-300">$ </span>
                <a href="{{ route('writeups.index') }}" class="text-cyan-400 hover:underline">cd ~/writeups</a><span class="animate-pulse">&#9608;</span>
            </p>
        </div>
    </div>
</x-layout>
