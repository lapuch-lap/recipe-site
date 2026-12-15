<x-app-layout>
    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if (session('status') === 'profile-updated')
                <div class="p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl">
                    Данные профиля обновлены.
                </div>
            @endif

            <!-- Profile Information -->
            <div class="bg-white shadow-sm border border-sand rounded-2xl p-8">
                <h2 class="font-serif text-xl font-bold text-stone-800">
                    Данные профиля
                </h2>
                <p class="text-sm text-stone-500 mt-1 mb-6">
                    Обновите имя, логин и электронную почту.
                </p>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-5 max-w-xl">
                    @csrf
                    @method('PATCH')

                    <div>
                        <x-input-label for="name" value="Имя" class="text-stone-700 font-semibold" />
                        <x-text-input id="name" name="name" type="text"
                                      class="mt-1 block w-full rounded-xl border-sand focus:border-warm-400 focus:ring-warm-300"
                                      :value="old('name', $user->name)" required autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="username" value="Логин" class="text-stone-700 font-semibold" />
                        <x-text-input id="username" name="username" type="text"
                                      class="mt-1 block w-full rounded-xl border-sand focus:border-warm-400 focus:ring-warm-300"
                                      :value="old('username', $user->username)" required autocomplete="username" />
                        <x-input-error :messages="$errors->get('username')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="email" value="Электронная почта" class="text-stone-700 font-semibold" />
                        <x-text-input id="email" name="email" type="email"
                                      class="mt-1 block w-full rounded-xl border-sand focus:border-warm-400 focus:ring-warm-300"
                                      :value="old('email', $user->email)" required autocomplete="email" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <button type="submit"
                            class="px-6 py-2.5 bg-warm-500 text-white font-semibold rounded-xl hover:bg-warm-600 transition shadow-sm">
                        Сохранить
                    </button>
                </form>
            </div>

            <!-- Мои рецепты -->
            <div class="bg-white shadow-sm border border-sand rounded-2xl p-8">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-6">
                    <div>
                        <h2 class="font-serif text-xl font-bold text-stone-800">Мои рецепты</h2>
                        <p class="text-sm text-stone-500 mt-1">Всё, что вы приготовили и записали</p>
                    </div>
                    <a href="{{ route('recipes.create') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-warm-500 text-white font-semibold rounded-xl hover:bg-warm-600 transition shadow-sm">
                        <span>＋</span> Добавить рецепт
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($recipes as $recipe)
                        <div class="bg-cream border border-sand rounded-2xl p-5 flex flex-col">
                            <h3 class="font-serif text-lg font-bold text-stone-800">
                                <a href="{{ route('recipes.show', $recipe) }}" class="hover:text-warm-600 transition">
                                    {{ $recipe->title }}
                                </a>
                            </h3>
                            <p class="text-xs text-stone-400 mt-1">{{ $recipe->created_at->format('d.m.Y') }}</p>
                            <p class="text-stone-600 text-sm mt-2 flex-1">
                                {{ \Illuminate\Support\Str::limit($recipe->description, 100) }}
                            </p>
                            <div class="mt-4 flex gap-4 text-sm font-semibold">
                                <a href="{{ route('recipes.edit', $recipe) }}" class="text-warm-600 hover:underline">
                                    Изменить
                                </a>
                                <form action="{{ route('recipes.destroy', $recipe) }}" method="POST"
                                      onsubmit="return confirm('Удалить рецепт?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline">
                                        Удалить
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-cream rounded-2xl p-8 text-center border border-sand">
                            <p class="text-4xl mb-3">📖</p>
                            <p class="text-stone-500">У вас пока нет рецептов.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $recipes->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>