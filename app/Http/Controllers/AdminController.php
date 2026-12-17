<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $users = User::withCount('recipes')->latest()->paginate(20);
        $recipes = Recipe::with('user')->latest()->paginate(20);

        return view('admin.dashboard', compact('users', 'recipes'));
    }

    public function deleteRecipe(Recipe $recipe)
    {
        $recipe->delete();

        return back()->with('success', 'Рецепт удалён.');
    }

    public function toggleBlock(User $user)
    {
        $user->update(['is_blocked' => ! $user->is_blocked]);

        return back()->with('success', $user->is_blocked
            ? 'Пользователь заблокирован.'
            : 'Пользователь разблокирован.');
    }
}