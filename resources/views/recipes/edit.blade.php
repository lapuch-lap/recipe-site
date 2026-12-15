<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-serif text-2xl font-bold text-stone-800">Редактирование рецепта</h2>
            <a href="{{ route('recipes.show', $recipe) }}" class="text-sm font-semibold text-warm-600 hover:underline">
                ← К рецепту
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm border border-sand rounded-2xl p-8">
                <form action="{{ route('recipes.update', $recipe) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="title" value="Название блюда" class="text-stone-700 font-semibold" />
                        <x-text-input id="title" name="title" type="text"
                                      class="mt-1 block w-full rounded-xl border-sand focus:border-warm-400 focus:ring-warm-300"
                                      :value="old('title', $recipe->title)" required />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Описание блюда" class="text-stone-700 font-semibold" />
                        <textarea id="description" name="description" rows="3" required
                                  class="mt-1 block w-full rounded-xl border-sand focus:border-warm-400 focus:ring-warm-300">{{ old('description', $recipe->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="ingredients" value="Ингредиенты" class="text-stone-700 font-semibold" />
                        <textarea id="ingredients" name="ingredients" rows="5" required
                                  class="mt-1 block w-full rounded-xl border-sand focus:border-warm-400 focus:ring-warm-300">{{ old('ingredients', $recipe->ingredients) }}</textarea>
                        <x-input-error :messages="$errors->get('ingredients')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="instructions" value="Рецепт приготовления" class="text-stone-700 font-semibold" />
                        <textarea id="instructions" name="instructions" rows="6" required
                                  class="mt-1 block w-full rounded-xl border-sand focus:border-warm-400 focus:ring-warm-300">{{ old('instructions', $recipe->instructions) }}</textarea>
                        <x-input-error :messages="$errors->get('instructions')" class="mt-2" />
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="submit"
                                class="px-6 py-2.5 bg-warm-500 text-white font-semibold rounded-xl hover:bg-warm-600 transition shadow-sm">
                            Обновить рецепт
                        </button>
                        <a href="{{ route('recipes.show', $recipe) }}"
                           class="px-6 py-2.5 bg-sand text-stone-700 font-semibold rounded-xl hover:bg-warm-100 transition">
                            Отмена
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>