<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(Category $category): View
    {
        $articles = $category->articles()
            ->published()
            ->with(['category', 'author'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest('published_at')
            ->paginate(10);

        return view('articles.index', [
            'articles' => $articles,
            'heading' => $category->name,
            'description' => $category->description,
            'currentCategory' => $category,
        ]);
    }
}
