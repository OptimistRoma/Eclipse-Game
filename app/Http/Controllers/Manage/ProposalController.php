<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\ModerationRequest;
use App\Models\Proposal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProposalController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        return view('manage.proposals.index', [
            'proposals' => Proposal::with(['user', 'reviewer'])
                ->withCount('votes')
                ->when(in_array($status, array_keys(Proposal::STATUSES), true), fn ($query) => $query->where('status', $status))
                ->latest()
                ->paginate(12)
                ->withQueryString(),
            'statuses' => Proposal::STATUSES,
            'currentStatus' => $status,
        ]);
    }

    public function update(ModerationRequest $request, Proposal $proposal): RedirectResponse
    {
        $proposal->update([
            'status' => $request->string('status'),
            'moderation_note' => $request->input('moderation_note'),
            'reviewer_id' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Решение сохранено, автор видит новый статус в кабинете.');
    }
}
