<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h2 class="font-serif text-2xl font-bold text-stone-800">Все рецепты</h2>
                <p class="text-sm text-stone-500">Открытия наших друзей</p>
            </div>

            @auth
                @if(!auth()->user()->is_blocked)
                    <a href="{{ route('recipes.create') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-warm-500 text-white font-semibold rounded-xl hover:bg-warm-600 transition shadow-sm">
                        <span>＋</span> Добавить рецепт
                    </a>
                @else
                    <span class="text-sm text-red-500 font-semibold">Ваш аккаунт заблокирован</span>
                @endif
            @else
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-warm-500 text-white font-semibold rounded-xl hover:bg-warm-600 transition shadow-sm">
                    Войти, чтобы добавить рецепт
                </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($recipes as $recipe)
                    <a href="{{ route('recipes.show', $recipe) }}"
                       class="group bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg hover:shadow-warm-100 border border-sand transition flex flex-col">
                        <h3 class="font-serif text-xl font-bold text-stone-800 group-hover:text-warm-600 transition">
                            {{ $recipe->title }}
                        </h3>
                        <p class="text-xs text-stone-400 mt-1 mb-3">
                            Автор: <span class="text-warm-600 font-semibold">{{ $recipe->user->username ?? 'Неизвестно' }}</span>
                        </p>
                        <p class="text-stone-600 text-sm flex-1 leading-relaxed">
                            {{ \Illuminate\Support\Str::limit($recipe->description, 130) }}
                        </p>
                        <span class="mt-4 text-warm-600 text-sm font-semibold group-hover:underline">
                            Смотреть рецепт →
                        </span>
                    </a>
                @empty
                    <div class="col-span-full bg-white rounded-2xl p-10 text-center border border-sand">
                        <p class="text-4xl mb-3">🥄</p>
                        <p class="text-stone-500">Рецептов пока нет. Будьте первым!</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $recipes->links() }}
            </div>
        </div>
    </div>
</x-app-layout>