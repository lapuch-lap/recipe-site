<x-guest-layout>
    <h1 class="font-serif text-2xl font-bold text-stone-800 mb-1">С возвращением!</h1>
    <p class="text-sm text-stone-500 mb-6">Войдите, чтобы делиться рецептами</p>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Username -->
        <div>
            <x-input-label for="username" value="Логин" class="text-stone-700 font-semibold" />
            <x-text-input id="username"
                          class="block mt-1 w-full rounded-xl border-sand focus:border-warm-400 focus:ring-warm-300"
                          type="text"
                          name="username"
                          :value="old('username')"
                          required
                          autofocus
                          autocomplete="username"
                          placeholder="Ваш логин" />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Пароль" class="text-stone-700 font-semibold" />
            <x-text-input id="password"
                          class="block mt-1 w-full rounded-xl border-sand focus:border-warm-400 focus:ring-warm-300"
                          type="password"
                          name="password"
                          required
                          autocomplete="current-password"
                          placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me"
                       type="checkbox"
                       class="rounded border-sand text-warm-500 shadow-sm focus:ring-warm-400"
                       name="remember">
                <span class="ms-2 text-sm text-stone-600">Запомнить меня</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-semibold text-warm-600 hover:text-warm-700"
                   href="{{ route('password.request') }}">
                    Забыли пароль?
                </a>
            @endif
        </div>

        <div class="pt-1">
            <button type="submit"
                    class="w-full py-3 bg-warm-500 text-white font-bold rounded-xl hover:bg-warm-600 transition shadow-sm">
                Войти
            </button>
        </div>

        <p class="text-center text-sm text-stone-500">
            Нет аккаунта?
            <a href="{{ route('register') }}" class="font-semibold text-warm-600 hover:underline">
                Зарегистрироваться
            </a>
        </p>
    </form>
</x-guest-layout>