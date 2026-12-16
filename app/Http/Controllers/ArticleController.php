<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function show(Article $article): View
    {
        $isPublished = $article->status === 'published'
            && $article->published_at !== null
            && $article->published_at->isPast();

        if (! $isPublished && ! (Auth::user()?->canManageArticles() ?? false)) {
            abort(404);
        }

        if ($isPublished) {
            $article->increment('views');
        }

        $article->load(['category', 'author', 'reviews.user'])
            ->loadAvg('reviews', 'rating')
            ->loadCount('reviews');

        $related = Article::published()
            ->where('category_id', $article->category_id)
            ->whereKeyNot($article->id)
            ->with(['category', 'author'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('articles.show', [
            'article' => $article,
            'related' => $related,
            'userReview' => Auth::check()
                ? $article->reviews->firstWhere('user_id', Auth::id())
                : null,
        ]);
    }
}
