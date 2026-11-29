<x-auth-split title="Login" :lines="[
    '$ ssh hacker@vault',
    'authenticating...',
    '[OK] connection established',
    'Welcome back, hacker.',
    'Enter your credentials to continue',
]">
    <p class="text-sm text-green-700">$ login</p>
    <h1 class="mt-1 text-2xl font-bold text-green-300">Welcome back</h1>
    <p class="mt-1 text-sm text-green-500/80">Log in to read full writeups, discover and save.</p>

    <form method="POST" action="{{ route('login') }}"
          x-data="{ loading: false, show: false }"
          @submit="loading = true"
          @pageshow.window="loading = false"
          class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="email" class="mb-1 block text-sm">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" autofocus
                   class="w-full rounded border border-green-500/40 bg-gray-950 px-3 py-2 focus:border-green-400 focus:outline-none">
            @error('email') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="mb-1 block text-sm">Password</label>
            <div class="relative">
                <input id="password" name="password" :type="show ? 'text' : 'password'" autocomplete="current-password"
                       class="w-full rounded border border-green-500/40 bg-gray-950 px-3 py-2 pr-16 focus:border-green-400 focus:outline-none">
                <button type="button" @click="show = !show"
                        class="absolute inset-y-0 right-3 text-xs text-green-700 hover:text-green-400"
                        x-text="show ? 'hide' : 'show'">show</button>
            </div>
            @error('password') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="remember"> Remember me
        </label>

        <button type="submit" :disabled="loading"
                class="w-full rounded border border-green-400 bg-green-500 py-2 font-bold text-gray-950 transition hover:bg-green-400 disabled:opacity-60">
            <span x-text="loading ? 'authenticating...' : 'Login'">Login</span>
        </button>
    </form>

    <p class="mt-6 text-sm text-green-700">
        No account yet?
        <a href="{{ route('register') }}" class="text-cyan-400 hover:underline">Create one</a>
    </p>
</x-auth-split>
