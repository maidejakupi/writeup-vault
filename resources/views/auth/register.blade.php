<x-auth-split title="Register" :lines="[
    '$ useradd -m hacker',
    'creating new user...',
    '[OK] home directory created',
    'Welcome to the vault.',
    'Pick a name and a password',
]">
    <p class="text-sm text-green-700">$ register</p>
    <h1 class="mt-1 text-2xl font-bold text-green-300">Create your account</h1>
    <p class="mt-1 text-sm text-green-500/80">Free, and it takes less than a minute.</p>

    <form method="POST" action="{{ route('register') }}"
          x-data="{ loading: false, show: false }"
          @submit="loading = true"
          @pageshow.window="loading = false"
          class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="name" class="mb-1 block text-sm">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" autofocus
                   class="w-full rounded border border-green-500/40 bg-gray-950 px-3 py-2 focus:border-green-400 focus:outline-none">
            @error('name') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="mb-1 block text-sm">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email"
                   class="w-full rounded border border-green-500/40 bg-gray-950 px-3 py-2 focus:border-green-400 focus:outline-none">
            @error('email') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="mb-1 block text-sm">Password</label>
            <div class="relative">
                <input id="password" name="password" :type="show ? 'text' : 'password'" autocomplete="new-password"
                       class="w-full rounded border border-green-500/40 bg-gray-950 px-3 py-2 pr-16 focus:border-green-400 focus:outline-none">
                <button type="button" @click="show = !show"
                        class="absolute inset-y-0 right-3 text-xs text-green-700 hover:text-green-400"
                        x-text="show ? 'hide' : 'show'">show</button>
            </div>
            @error('password') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1 block text-sm">Confirm password</label>
            <input id="password_confirmation" name="password_confirmation" :type="show ? 'text' : 'password'" autocomplete="new-password"
                   class="w-full rounded border border-green-500/40 bg-gray-950 px-3 py-2 focus:border-green-400 focus:outline-none">
        </div>

        <button type="submit" :disabled="loading"
                class="w-full rounded border border-green-400 bg-green-500 py-2 font-bold text-gray-950 transition hover:bg-green-400 disabled:opacity-60">
            <span x-text="loading ? 'creating account...' : 'Create account'">Create account</span>
        </button>
    </form>

    <p class="mt-6 text-sm text-green-700">
        Already have access?
        <a href="{{ route('login') }}" class="text-cyan-400 hover:underline">Log in</a>
    </p>
</x-auth-split>
