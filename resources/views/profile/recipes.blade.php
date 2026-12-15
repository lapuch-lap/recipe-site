<x-app-layout>
    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($recipes as $recipe)
                    <div class="bg-white shadow-sm border border-sand rounded-2xl p-6 flex flex-col">
                        <h3 class="font-serif text-lg font-bold text-stone-800">
                            <a href="{{ route('recipes.show', $recipe) }}" class="hover:text-warm-600 transition">
                                {{ $recipe->title }}
                            </a>
                        </h3>
                        <p class="text-xs text-stone-400 mt-1">{{ $recipe->created_at->format('d.m.Y') }}</p>
                        <p class="text-stone-600 text-sm mt-3 flex-1">
                            {{ \Illuminate\Support\Str::limit($recipe->description, 110) }}
                        </p>
                        <div class="mt-5 flex gap-4 text-sm font-semibold">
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
                    <div class="col-span-full bg-white rounded-2xl p-10 text-center border border-sand">
                        <p class="text-4xl mb-3">📖</p>
                        <p class="text-stone-500 mb-4">У вас пока нет рецептов.</p>
                        <a href="{{ route('recipes.create') }}"
                           class="inline-block px-5 py-2.5 bg-warm-500 text-white font-semibold rounded-xl hover:bg-warm-600 transition">
                            Создать первый рецепт
                        </a>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $recipes->links() }}
            </div>
        </div>
    </div>
</x-app-layout>