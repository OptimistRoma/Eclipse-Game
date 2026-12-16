<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $articles = Article::published()
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($nested) use ($query) {
                    $nested->where('title', 'like', "%{$query}%")
                        ->orWhere('excerpt', 'like', "%{$query}%")
                        ->orWhere('content', 'like', "%{$query}%");
                });
            }, fn ($builder) => $builder->whereRaw('1 = 0'))
            ->with(['category', 'author'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('articles.index', [
            'articles' => $articles,
            'heading' => 'Поиск по материалам',
            'description' => $query === '' ? 'Введите запрос в строке поиска.' : "Результаты по запросу «{$query}»",
            'query' => $query,
        ]);
    }
}
