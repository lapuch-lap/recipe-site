<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h2 class="font-serif text-2xl font-bold text-stone-800">{{ $recipe->title }}</h2>
                <p class="text-sm text-stone-500">
                    Автор: <span class="text-warm-600 font-semibold">{{ $recipe->user->username ?? 'Неизвестно' }}</span>
                </p>
            </div>
            <a href="{{ route('recipes.index') }}"
               class="text-sm font-semibold text-warm-600 hover:underline">
                ← Ко всем рецептам
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm border border-sand rounded-2xl p-8 space-y-8">
                <section>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-warm-500 mb-2">Описание</h3>
                    <p class="text-stone-700 leading-relaxed whitespace-pre-line">{{ $recipe->description }}</p>
                </section>

                <section class="bg-warm-50/60 rounded-xl p-5 border border-warm-100">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-warm-500 mb-2">Ингредиенты</h3>
                    <p class="text-stone-700 leading-relaxed whitespace-pre-line">{{ $recipe->ingredients }}</p>
                </section>

                <section>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-warm-500 mb-2">Приготовление</h3>
                    <p class="text-stone-700 leading-relaxed whitespace-pre-line">{{ $recipe->instructions }}</p>
                </section>

                <div class="flex flex-wrap gap-3 pt-4 border-t border-sand">
                    @auth
                        @can('update', $recipe)
                            <a href="{{ route('recipes.edit', $recipe) }}"
                               class="px-5 py-2.5 bg-warm-500 text-white font-semibold rounded-xl hover:bg-warm-600 transition">
                                Редактировать
                            </a>
                        @endcan

                        @can('delete', $recipe)
                            <form action="{{ route('recipes.destroy', $recipe) }}" method="POST"
                                  onsubmit="return confirm('Удалить рецепт?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-5 py-2.5 bg-white border border-red-200 text-red-600 font-semibold rounded-xl hover:bg-red-50 transition">
                                    Удалить
                                </button>
                            </form>
                        @endcan
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-app-layout>