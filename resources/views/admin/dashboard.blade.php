<x-app-layout>
    <x-slot name="header">
        <h2 class="font-serif text-2xl font-bold text-stone-800">Панель администратора</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            @if(session('success'))
                <div class="p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Пользователи --}}
            <div class="bg-white shadow-sm border border-sand rounded-2xl p-6">
                <h3 class="font-serif text-lg font-bold text-stone-800 mb-4">Пользователи</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b border-sand text-xs uppercase tracking-wider text-stone-400">
                                <th class="py-3 pr-4">Логин</th>
                                <th class="py-3 pr-4">Email</th>
                                <th class="py-3 pr-4">Рецептов</th>
                                <th class="py-3 pr-4">Статус</th>
                                <th class="py-3">Действие</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr class="border-b border-sand/60">
                                    <td class="py-3 pr-4 font-semibold text-stone-800">{{ $user->username }}</td>
                                    <td class="py-3 pr-4 text-stone-500">{{ $user->email }}</td>
                                    <td class="py-3 pr-4">{{ $user->recipes_count }}</td>
                                    <td class="py-3 pr-4">
                                        @if($user->is_blocked)
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">Заблокирован</span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Активен</span>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <form action="{{ route('admin.users.toggle-block', $user) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                    class="text-sm font-semibold {{ $user->is_blocked ? 'text-green-600 hover:text-green-700' : 'text-red-500 hover:text-red-700' }}">
                                                {{ $user->is_blocked ? 'Разблокировать' : 'Заблокировать' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $users->links() }}</div>
            </div>

            {{-- Рецепты --}}
            <div class="bg-white shadow-sm border border-sand rounded-2xl p-6">
                <h3 class="font-serif text-lg font-bold text-stone-800 mb-4">Рецепты</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b border-sand text-xs uppercase tracking-wider text-stone-400">
                                <th class="py-3 pr-4">Название</th>
                                <th class="py-3 pr-4">Автор</th>
                                <th class="py-3 pr-4">Дата</th>
                                <th class="py-3">Действие</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recipes as $recipe)
                                <tr class="border-b border-sand/60">
                                    <td class="py-3 pr-4">
                                        <a href="{{ route('recipes.show', $recipe) }}" class="font-semibold text-warm-600 hover:underline">
                                            {{ $recipe->title }}
                                        </a>
                                    </td>
                                    <td class="py-3 pr-4 text-stone-500">{{ $recipe->user->username ?? '—' }}</td>
                                    <td class="py-3 pr-4 text-stone-500">{{ $recipe->created_at->format('d.m.Y') }}</td>
                                    <td class="py-3">
                                        <form action="{{ route('admin.recipes.delete', $recipe) }}" method="POST"
                                              onsubmit="return confirm('Удалить рецепт?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm font-semibold text-red-500 hover:text-red-700">
                                                Удалить
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $recipes->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>