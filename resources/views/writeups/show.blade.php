<x-layout>
    <x-slot:title>{{ $writeup->title }}</x-slot:title>

    <a href="{{ route('writeups.index') }}" class="text-sm text-cyan-400 hover:underline">
        &larr; cd ..
    </a>

    <article class="mt-4 bg-gray-900 border border-green-500/30 rounded-lg p-8">
        <h1 class="text-3xl font-bold text-green-300">{{ $writeup->title }}</h1>

        <div class="mt-3 flex flex-wrap gap-2">
            <span class="px-2 py-1 text-xs border border-cyan-500 text-cyan-400 rounded">{{ $writeup->category }}</span>
            <x-difficulty-badge :level="$writeup->difficulty" />
            <span class="px-2 py-1 text-xs border border-purple-500 text-purple-400 rounded">{{ $writeup->platform }}</span>
        </div>

        <p class="mt-3 text-sm text-green-700">
            author:
            <a href="{{ route('hackers.show', $writeup->user) }}" class="text-cyan-400 hover:underline">{{ $writeup->user->name }}</a>
            &middot; {{ $writeup->created_at->diffForHumans() }}
            &middot; {{ $writeup->reading_time }} min read
        </p>

        {{-- Logged-in users: the full writeup --}}
        @auth
            @php
                // Split the text so that flags like THM{...} or HTB{...} become separate parts
                $parts = preg_split('/([A-Za-z0-9_]{2,12}\{[^}\s]+\})/', $writeup->body, -1, PREG_SPLIT_DELIM_CAPTURE);
            @endphp

            <div class="mt-6 whitespace-pre-line text-green-400">@foreach ($parts as $i => $part)@if ($i % 2 === 1)<x-flag :flag="$part" />@else{{ $part }}@endif @endforeach</div>

            <p class="mt-4 text-xs text-green-700">// flags are hidden, click one to reveal it</p>

            <div class="mt-6">
                @if (auth()->user()->bookmarks()->where('writeups.id', $writeup->id)->exists())
                    <form method="POST" action="{{ route('bookmarks.destroy', $writeup) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="border border-yellow-500 bg-yellow-950/40 text-yellow-300 rounded px-4 py-2 text-sm hover:bg-yellow-500 hover:text-gray-950 transition">
                            &#9733; saved &middot; click to remove
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('bookmarks.store', $writeup) }}">
                        @csrf
                        <button type="submit"
                                class="border border-green-500 rounded px-4 py-2 text-sm hover:bg-green-500 hover:text-gray-950 transition">
                            &#9734; save writeup
                        </button>
                    </form>
                @endif
            </div>
        @endauth

        {{-- Guests: only a short preview, the rest is locked --}}
        @guest
            <div class="mt-6 whitespace-pre-line text-green-400">{{ $writeup->teaser() }}</div>

            <div class="-mt-16 h-16 bg-gradient-to-t from-gray-900 to-transparent"></div>

            <div class="relative mt-2 rounded-lg border border-green-500/40 bg-gray-950 p-8 text-center shadow-[0_0_30px_rgba(34,197,94,0.15)]">
                <p class="text-3xl">&#128274;</p>
                <h2 class="mt-2 text-xl font-bold text-green-300">The rest of this writeup is locked</h2>
                <p class="mt-2 text-sm text-green-500/80">
                    Create a free account to read the full writeup, reveal the flag and save it for later.
                </p>

                <div class="mt-6 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <a href="{{ route('register') }}"
                       class="rounded border border-green-400 bg-green-500 px-6 py-2 font-bold text-gray-950 transition hover:bg-green-400">
                        Create account
                    </a>
                    <a href="{{ route('login') }}"
                       class="rounded border border-green-500/60 px-6 py-2 transition hover:border-green-400">
                        Log in
                    </a>
                </div>
            </div>
        @endguest

        @canany(['update', 'delete'], $writeup)
            <div class="mt-8 flex gap-3 border-t border-green-500/20 pt-6">
                @can('update', $writeup)
                    <a href="{{ route('writeups.edit', $writeup) }}"
                       class="border border-cyan-500 text-cyan-400 rounded px-4 py-2 text-sm hover:bg-cyan-500 hover:text-gray-950 transition">
                        Edit
                    </a>
                @endcan

                @can('delete', $writeup)
                    <form method="POST" action="{{ route('writeups.destroy', $writeup) }}"
                          onsubmit="return confirm('Delete this writeup?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="border border-red-500 text-red-400 rounded px-4 py-2 text-sm hover:bg-red-500 hover:text-gray-950 transition">
                            Delete
                        </button>
                    </form>
                @endcan
            </div>
        @endcanany
    </article>

    {{-- Comments: only for logged-in users --}}
    @auth
        <section id="comments" class="mt-8 scroll-mt-8 bg-gray-900 border border-green-500/30 rounded-lg p-8">
            <h2 class="text-xl font-bold text-green-300">// comments ({{ $comments->count() }})</h2>

            <form method="POST" action="{{ route('comments.store', $writeup) }}" class="mt-4">
                @csrf

                <textarea name="body" rows="3" placeholder="write a comment..."
                          class="w-full bg-gray-950 border border-green-500/40 rounded px-3 py-2 focus:outline-none focus:border-green-400">{{ old('body') }}</textarea>
                @error('body') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror

                <button type="submit"
                        class="mt-3 border border-green-500 rounded px-5 py-2 text-sm hover:bg-green-500 hover:text-gray-950 transition">
                    Post comment
                </button>
            </form>

            <div class="mt-8 space-y-4">
                @forelse ($comments as $comment)
                    <div class="rounded border border-green-500/20 p-4">
                        <div class="flex items-center justify-between text-xs text-green-700">
                            <span>
                                <a href="{{ route('hackers.show', $comment->user) }}" class="text-cyan-400 hover:underline">{{ $comment->user->name }}</a>
                                &middot; {{ $comment->created_at->diffForHumans() }}
                            </span>

                            @can('delete', $comment)
                                <form method="POST" action="{{ route('comments.destroy', $comment) }}"
                                      onsubmit="return confirm('Delete this comment?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:underline">delete</button>
                                </form>
                            @endcan
                        </div>

                        <p class="mt-2 whitespace-pre-line text-sm text-green-400">{{ $comment->body }}</p>
                    </div>
                @empty
                    <p class="text-sm text-green-700">No comments yet. Be the first.</p>
                @endforelse
            </div>
        </section>
    @endauth
</x-layout>
