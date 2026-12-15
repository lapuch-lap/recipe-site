<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    use AuthorizesRequests;

    /**
     * Список всех рецептов (доступен всем)
     */
    public function index()
    {
        $recipes = Recipe::with('user')->latest()->paginate(12);

        return view('recipes.index', compact('recipes'));
    }

    /**
     * Форма создания рецепта
     */
    public function create()
    {
        return view('recipes.create');
    }

    /**
     * Сохранение нового рецепта
     */
    public function store(Request $request)
    {
        if ($request->user()->is_blocked) {
            abort(403, 'Ваш аккаунт заблокирован.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'ingredients' => 'required|string',
            'instructions' => 'required|string',
        ]);

        $request->user()->recipes()->create($validated);

        return redirect()->route('recipes.index')->with('success', 'Рецепт создан.');
    }

    /**
     * Страница просмотра рецепта (доступна всем)
     */
    public function show(Recipe $recipe)
    {
        return view('recipes.show', compact('recipe'));
    }

    /**
     * Форма редактирования рецепта (только автор)
     */
    public function edit(Recipe $recipe)
    {
        $this->authorize('update', $recipe);

        return view('recipes.edit', compact('recipe'));
    }

    /**
     * Обновление рецепта (только автор)
     */
    public function update(Request $request, Recipe $recipe)
    {
        $this->authorize('update', $recipe);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'ingredients' => 'required|string',
            'instructions' => 'required|string',
        ]);

        $recipe->update($validated);

        return redirect()->route('recipes.show', $recipe)->with('success', 'Рецепт обновлён.');
    }

    /**
     * Удаление рецепта (только автор)
     */
    public function destroy(Recipe $recipe)
    {
        $this->authorize('delete', $recipe);

        $recipe->delete();

        return redirect()->route('recipes.index')->with('success', 'Рецепт удалён.');
    }
}