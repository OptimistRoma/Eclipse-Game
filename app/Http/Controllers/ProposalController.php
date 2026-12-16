<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProposalRequest;
use App\Models\Proposal;
use App\Models\ProposalVote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ProposalController extends Controller
{
    public function store(ProposalRequest $request): RedirectResponse
    {
        Auth::user()->proposals()->create([
            ...$request->safe()->only(['title', 'summary', 'body']),
            'status' => 'pending',
        ]);

        return redirect()->route('cabinet')->with('success', 'Заявка отправлена. Теперь её видят читатели и редакция.');
    }

    public function vote(Proposal $proposal): RedirectResponse
    {
        if ($proposal->user_id === Auth::id()) {
            return back()->with('error', 'За собственную заявку голосовать нельзя.');
        }

        if ($proposal->status === 'rejected') {
            return back()->with('error', 'Голосование за отклонённые заявки закрыто.');
        }

        $vote = ProposalVote::where('proposal_id', $proposal->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($vote) {
            $vote->delete();
            $message = 'Голос отозван.';
        } else {
            ProposalVote::create(['proposal_id' => $proposal->id, 'user_id' => Auth::id()]);
            $message = 'Голос учтён. Спасибо за участие!';
        }

        return back()->with('success', $message);
    }
}
