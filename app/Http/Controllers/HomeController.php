<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Proposal;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featured = Article::published()
            ->with(['category', 'author'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest('published_at')
            ->first();

        $articles = Article::published()
            ->when($featured, fn ($query) => $query->whereKeyNot($featured->id))
            ->with(['category', 'author'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest('published_at')
            ->paginate(9);

        $popularProposals = Proposal::with('user')
            ->withCount('votes')
            ->whereIn('status', ['pending', 'in_progress'])
            ->orderByDesc('votes_count')
            ->limit(3)
            ->get();

        return view('home', [
            'featured' => $featured,
            'articles' => $articles,
            'popularProposals' => $popularProposals,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}
