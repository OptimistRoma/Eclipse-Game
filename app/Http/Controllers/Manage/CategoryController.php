<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('manage.categories.index', [
            'categories' => Category::withCount('articles')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('manage.categories.create');
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::create($request->safe()->only(['name', 'slug', 'description']));

        return redirect()->route('manage.categories.index')->with('success', 'Категория создана.');
    }

    public function edit(Category $category): View
    {
        return view('manage.categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->safe()->only(['name', 'slug', 'description']));

        return redirect()->route('manage.categories.index')->with('success', 'Категория обновлена.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->articles()->exists()) {
            return back()->with('error', 'Сначала перенесите материалы из этой категории.');
        }

        $category->delete();

        return redirect()->route('manage.categories.index')->with('success', 'Категория удалена.');
    }
}
