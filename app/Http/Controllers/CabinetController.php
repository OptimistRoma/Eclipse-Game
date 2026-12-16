<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CabinetController extends Controller
{
    public function __invoke(): View
    {
        $user = Auth::user();
        $myProposals = $user->proposals()->withCount('votes')->latest()->get();
        $communityProposals = Proposal::with('user')
            ->withCount('votes')
            ->withExists(['votes as voted_by_user' => fn ($query) => $query->where('user_id', $user->id)])
            ->orderByDesc('votes_count')
            ->latest()
            ->paginate(8, ['*'], 'community_page');

        return view('cabinet.index', [
            'user' => $user,
            'myProposals' => $myProposals,
            'communityProposals' => $communityProposals,
            'reviewsCount' => Review::where('user_id', $user->id)->count(),
        ]);
    }
}
