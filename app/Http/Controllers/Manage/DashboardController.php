<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Proposal;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('manage.dashboard', [
            'articlesCount' => Article::count(),
            'publishedCount' => Article::published()->count(),
            'pendingCount' => Proposal::where('status', 'pending')->count(),
            'usersCount' => User::count(),
            'reviewsCount' => Review::count(),
            'latestArticles' => Article::with(['category', 'author'])->latest()->limit(5)->get(),
            'popularProposals' => Proposal::with('user')->withCount('votes')->orderByDesc('votes_count')->limit(5)->get(),
        ]);
    }
}
