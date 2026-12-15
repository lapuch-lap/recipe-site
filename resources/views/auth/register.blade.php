<x-guest-layout>
    <h1 class="font-serif text-2xl font-bold text-stone-800 mb-1">Добро пожаловать!</h1>
    <p class="text-sm text-stone-500 mb-6">Создайте аккаунт и делитесь любимыми рецептами</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" value="Имя" class="text-stone-700 font-semibold" />
            <x-text-input id="name"
                          class="block mt-1 w-full rounded-xl border-sand focus:border-warm-400 focus:ring-warm-300"
                          type="text"
                          name="name"
                          :value="old('name')"
                          required
                          autofocus
                          autocomplete="name"
                          placeholder="Как к вам обращаться" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Username -->
        <div>
            <x-input-label for="username" value="Логин" class="text-stone-700 font-semibold" />
            <x-text-input id="username"
                          class="block mt-1 w-full rounded-xl border-sand focus:border-warm-400 focus:ring-warm-300"
                          type="text"
                          name="username"
                          :value="old('username')"
                          required
                          autocomplete="username"
                          placeholder="Придумайте логин" />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- Email -->
        <div>
            <x-input-label for="email" value="Электронная почта" class="text-stone-700 font-semibold" />
            <x-text-input id="email"
                          class="block mt-1 w-full rounded-xl border-sand focus:border-warm-400 focus:ring-warm-300"
                          type="email"
                          name="email"
                          :value="old('email')"
                          required
                          autocomplete="email"
                          placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Пароль" class="text-stone-700 font-semibold" />
            <x-text-input id="password"
                          class="block mt-1 w-full rounded-xl border-sand focus:border-warm-400 focus:ring-warm-300"
                          type="password"
                          name="password"
                          required
                          autocomplete="new-password"
                          placeholder="Минимум 8 символов" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" value="Подтверждение пароля" class="text-stone-700 font-semibold" />
            <x-text-input id="password_confirmation"
                          class="block mt-1 w-full rounded-xl border-sand focus:border-warm-400 focus:ring-warm-300"
                          type="password"
                          name="password_confirmation"
                          required
                          autocomplete="new-password"
                          placeholder="Повторите пароль" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-1">
            <button type="submit"
                    class="w-full py-3 bg-warm-500 text-white font-bold rounded-xl hover:bg-warm-600 transition shadow-sm">
                Зарегистрироваться
            </button>
        </div>

        <p class="text-center text-sm text-stone-500">
            Уже есть аккаунт?
            <a href="{{ route('login') }}" class="font-semibold text-warm-600 hover:underline">
                Войти
            </a>
        </p>
    </form>
</x-guest-layout>