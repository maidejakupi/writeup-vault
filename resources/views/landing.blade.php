<x-layout>
    <x-slot:title>Welcome to Writeup Vault</x-slot:title>

    <div x-data="boot(@js($stats))">

        {{-- Boot sequence --}}
        <div class="mx-auto mt-4 max-w-2xl rounded-lg border border-green-500/40 bg-gray-950/90 shadow-[0_0_30px_rgba(34,197,94,0.15)]">
            <div class="flex items-center gap-2 border-b border-green-500/30 px-4 py-2">
                <span class="h-3 w-3 rounded-full bg-red-500"></span>
                <span class="h-3 w-3 rounded-full bg-yellow-500"></span>
                <span class="h-3 w-3 rounded-full bg-green-500"></span>
                <span class="ml-2 text-xs text-green-700">vault@boot: ~</span>
            </div>

            <div class="min-h-[10rem] space-y-1 p-4 text-sm">
                <template x-for="(line, i) in shown" :key="i">
                    <p>
                        <span class="text-green-700">[</span><span x-text="line.status"
                                                                   :class="line.status === 'OK' ? 'text-green-400' : 'text-yellow-400'"
                                                                   class="inline-block w-12 text-center"></span><span class="text-green-700">]</span>
                        <span x-text="line.text" class="text-green-500"></span>
                    </p>
                </template>
                <p x-show="!ready"><span class="animate-pulse">&#9608;</span></p>
            </div>
        </div>

        {{-- Everything below fades in when the boot sequence finishes --}}
        <div x-show="ready" x-cloak x-transition.opacity.duration.700ms>

            {{-- Hero --}}
            <section class="py-16 text-center">
                <p class="text-sm text-green-700">$ sudo unlock vault</p>

                <h1 class="mx-auto mt-4 max-w-3xl text-4xl font-bold leading-tight text-green-300 md:text-6xl">
                    Every CTF you solve,<br>
                    <span class="text-green-400">locked in one vault</span><span class="animate-pulse">_</span>
                </h1>

                <p class="mx-auto mt-6 max-w-2xl text-green-500/80">
                    Write down how you cracked it. Read how others did. Swipe through writeups
                    from TryHackMe, HackTheBox and picoCTF, and save the ones worth learning from.
                </p>

                <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
                    <a href="{{ route('register') }}"
                       class="rounded border border-green-400 bg-green-500 px-8 py-3 font-bold text-gray-950 shadow-[0_0_25px_rgba(34,197,94,0.45)] transition hover:bg-green-400">
                        Enter the vault &rarr;
                    </a>
                    <a href="{{ route('login') }}"
                       class="rounded border border-green-500/60 px-8 py-3 transition hover:border-green-400 hover:text-green-200">
                        I already have access
                    </a>
                </div>

                <p class="mt-4 text-xs text-green-700">
                    free &middot; no card &middot; or just
                    <a href="{{ route('writeups.index') }}" class="text-cyan-400 hover:underline">browse the titles</a>
                </p>

                <div class="mx-auto mt-12 grid max-w-md grid-cols-3 gap-4">
                    <div class="rounded border border-green-500/30 bg-gray-900/80 p-4">
                        <p class="text-3xl font-bold text-green-300">{{ $stats['writeups'] }}</p>
                        <p class="text-xs text-green-700">writeups</p>
                    </div>
                    <div class="rounded border border-green-500/30 bg-gray-900/80 p-4">
                        <p class="text-3xl font-bold text-green-300">{{ $stats['authors'] }}</p>
                        <p class="text-xs text-green-700">hackers</p>
                    </div>
                    <div class="rounded border border-green-500/30 bg-gray-900/80 p-4">
                        <p class="text-3xl font-bold text-green-300">{{ $stats['categories'] }}</p>
                        <p class="text-xs text-green-700">categories</p>
                    </div>
                </div>
            </section>

            {{-- Locked preview --}}
            <section class="py-10">
                <h2 class="text-center text-2xl font-bold text-green-300">// recently added</h2>
                <p class="mt-2 text-center text-sm text-green-700">log in to read the full writeups</p>

                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    @foreach ($preview as $writeup)
                        <a href="{{ route('login') }}"
                           class="glow-card relative block overflow-hidden rounded-lg border border-green-500/30 bg-gray-900 p-5 hover:border-green-400">
                            <h3 class="text-lg font-semibold text-green-300">{{ $writeup->title }}</h3>

                            <div class="mt-2 flex flex-wrap gap-2">
                                <span class="rounded border border-cyan-500 px-2 py-1 text-xs text-cyan-400">{{ $writeup->category }}</span>
                                <x-difficulty-badge :level="$writeup->difficulty" />
                                <span class="rounded border border-purple-500 px-2 py-1 text-xs text-purple-400">{{ $writeup->platform }}</span>
                            </div>

                            {{-- Fake text, blurred. The real writeup is not sent to guests here. --}}
                            <div class="mt-4 select-none space-y-2 text-sm text-green-500/80 blur-sm" aria-hidden="true">
                                <p>Recon I started with a full port scan and found something interesting on the web service.</p>
                                <p>Exploitation After testing a few payloads I got a foothold and found the next clue.</p>
                            </div>

                            <div class="absolute inset-x-0 bottom-0 flex items-center justify-center gap-2 bg-gradient-to-t from-gray-900 via-gray-900/90 to-transparent px-4 pb-4 pt-12 text-sm text-green-300">
                                <span>&#128274;</span> log in to read
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>

            {{-- How it works --}}
            <section class="py-14">
                <h2 class="text-center text-2xl font-bold text-green-300">// how it works</h2>

                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    <div class="rounded-lg border border-green-500/30 bg-gray-900/80 p-6">
                        <p class="text-sm text-green-700">$ write</p>
                        <h3 class="mt-2 text-lg font-bold text-green-300">Document your wins</h3>
                        <p class="mt-2 text-sm text-green-500/80">
                            Turn every solved challenge into a clean writeup: recon, exploitation, lesson, flag.
                        </p>
                    </div>

                    <div class="rounded-lg border border-green-500/30 bg-gray-900/80 p-6">
                        <p class="text-sm text-green-700">$ share</p>
                        <h3 class="mt-2 text-lg font-bold text-green-300">Without spoilers</h3>
                        <p class="mt-2 text-sm text-green-500/80">
                            Flags stay blurred until the reader clicks them, so nobody gets the answer by accident.
                        </p>
                    </div>

                    <div class="rounded-lg border border-green-500/30 bg-gray-900/80 p-6">
                        <p class="text-sm text-green-700">$ discover</p>
                        <h3 class="mt-2 text-lg font-bold text-green-300">Swipe and save</h3>
                        <p class="mt-2 text-sm text-green-500/80">
                            Swipe through writeups from other hackers and keep the best ones in your own saved list.
                        </p>
                    </div>
                </div>
            </section>

            {{-- Final call to action --}}
            <section class="py-14 text-center">
                <h2 class="text-3xl font-bold text-green-300">Ready to get in?</h2>
                <a href="{{ route('register') }}"
                   class="mt-6 inline-block rounded border border-green-400 bg-green-500 px-8 py-3 font-bold text-gray-950 shadow-[0_0_25px_rgba(34,197,94,0.45)] transition hover:bg-green-400">
                    Create your account &rarr;
                </a>
            </section>
        </div>
    </div>
</x-layout>
