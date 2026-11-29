<x-layout>
    <x-slot:title>Discover</x-slot:title>

    <div x-data="swipe({ deck: @js($deck), csrf: @js(csrf_token()), saved: {{ $savedCount }} })"
         @keydown.window.arrow-right="key($event, true)"
         @keydown.window.arrow-left="key($event, false)"
         class="mx-auto max-w-md">

        <div class="mb-6 text-center">
            <p class="text-sm text-green-700">$ ./discover --mode swipe</p>
            <h1 class="mt-1 text-3xl font-bold text-green-300">Discover</h1>
            <p class="mt-2 text-sm text-green-500/80">Swipe right to save a writeup, left to skip it.</p>
        </div>

        {{-- Card stack --}}
        <div class="relative h-[26rem] select-none">
            <template x-for="item in visible" :key="item.card.id">
                <article
                    @pointerdown="item.depth === 0 && start($event)"
                    @pointermove="item.depth === 0 && move($event)"
                    @pointerup="item.depth === 0 && end()"
                    @pointercancel="item.depth === 0 && end()"
                    :style="cardStyle(item.depth)"
                    class="absolute inset-0 flex cursor-grab flex-col rounded-lg border border-green-500/40 bg-gray-900 p-6 shadow-[0_0_30px_rgba(34,197,94,0.15)] active:cursor-grabbing"
                    style="touch-action: pan-y;">

                    {{-- Stamps that appear while dragging --}}
                    <template x-if="item.depth === 0">
                        <div>
                            <span :style="`opacity: ${saveOpacity}`"
                                  class="pointer-events-none absolute left-4 top-4 -rotate-12 rounded border-2 border-green-400 px-3 py-1 text-xl font-bold text-green-400">
                                SAVE
                            </span>
                            <span :style="`opacity: ${skipOpacity}`"
                                  class="pointer-events-none absolute right-4 top-4 rotate-12 rounded border-2 border-red-400 px-3 py-1 text-xl font-bold text-red-400">
                                SKIP
                            </span>
                        </div>
                    </template>

                    <h2 x-text="item.card.title" class="mt-8 text-2xl font-bold text-green-300"></h2>

                    <div class="mt-3 flex flex-wrap gap-2">
                        <span x-text="item.card.category"
                              class="rounded border border-cyan-500 px-2 py-1 text-xs text-cyan-400"></span>
                        <span x-text="item.card.difficulty"
                              :class="{
                                  'border-green-500 text-green-400': item.card.difficulty === 'Easy',
                                  'border-yellow-500 text-yellow-400': item.card.difficulty === 'Medium',
                                  'border-red-500 text-red-400': item.card.difficulty === 'Hard',
                              }"
                              class="rounded border px-2 py-1 text-xs"></span>
                        <span x-text="item.card.platform"
                              class="rounded border border-purple-500 px-2 py-1 text-xs text-purple-400"></span>
                    </div>

                    <p x-text="item.card.excerpt"
                       class="mt-4 flex-1 overflow-hidden whitespace-pre-line text-sm text-green-500/80"></p>

                    <div class="mt-4 flex items-center justify-between text-xs text-green-700">
                        <span x-text="item.card.author + ' · ' + item.card.reading_time + ' min read'"></span>
                        <a :href="item.card.url" @pointerdown.stop
                           class="text-cyan-400 hover:underline">read full &rarr;</a>
                    </div>
                </article>
            </template>

            {{-- Shown when the deck is finished --}}
            <div x-show="done" x-cloak
                 class="absolute inset-0 flex flex-col items-center justify-center rounded-lg border border-dashed border-green-500/40 p-6 text-center">
                <p class="text-xl text-green-300">// deck empty</p>
                <p class="mt-2 text-sm text-green-700">You have seen every writeup for now.</p>
                <a href="{{ route('dashboard') }}"
                   class="mt-6 rounded border border-green-500 px-5 py-2 text-sm transition hover:bg-green-500 hover:text-gray-950">
                    View saved writeups
                </a>
            </div>
        </div>

        {{-- Buttons for people who don't want to drag --}}
        <div class="mt-8 flex items-center justify-center gap-6">
            <button type="button" @click="decide(false)" :disabled="done"
                    class="rounded border border-red-500 px-6 py-2 text-red-400 transition hover:bg-red-500 hover:text-gray-950 disabled:cursor-not-allowed disabled:opacity-40">
                &larr; skip
            </button>
            <button type="button" @click="decide(true)" :disabled="done"
                    class="rounded border border-green-500 px-6 py-2 text-green-400 transition hover:bg-green-500 hover:text-gray-950 disabled:cursor-not-allowed disabled:opacity-40">
                save &rarr;
            </button>
        </div>

        <p class="mt-6 text-center text-sm text-green-700">
            <span x-text="saved" class="text-green-300"></span> saved &middot;
            <a href="{{ route('dashboard') }}" class="text-cyan-400 hover:underline">view saved</a>
        </p>
        <p class="mt-2 text-center text-xs text-green-900">drag a card, or use the arrow keys</p>
    </div>
</x-layout>
