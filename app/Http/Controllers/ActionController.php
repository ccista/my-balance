<?php

namespace App\Http\Controllers;

use App\Models\Action;
use App\Models\Category;
use Illuminate\Http\Request;

class ActionController extends Controller
{
    // Список действий
        public function index()
        {
            $actions = Action::with('category')
                ->withCount('events')
                ->orderByDesc('created_at')
                ->get();

            return view('actions.index', compact('actions'));
        }

        // Форма создания
        public function create()
        {
            $categories = Category::orderBy('name')->get();

            return view('actions.create', compact('categories'));
        }

        // Сохранение нового действия
        public function store(Request $request)
        {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'category_id' => 'nullable|exists:categories,id',
                'description' => 'nullable|string',
            ]);

            Action::create($validated);

            return redirect()
                ->route('actions.index')
                ->with('success', 'Действие успешно добавлено!');
        }

        // Форма редактирования
        public function edit(Action $action)
        {
            $categories = Category::orderBy('name')->get();

            return view('actions.edit', compact('action', 'categories'));
        }

        // Обновление
        public function update(Request $request, Action $action)
        {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'category_id' => 'nullable|exists:categories,id',
                'description' => 'nullable|string',
            ]);

            $action->update($validated);

            return redirect()
                ->route('actions.index')
                ->with('success', 'Действие обновлено!');
        }

        // Архивирование
        public function archive(Action $action)
        {
            $action->update([
                'is_active' => !$action->is_active,
            ]);

            return redirect()
                ->route('actions.index')
                ->with('success', 'Статус действия изменён!');
        }
}
