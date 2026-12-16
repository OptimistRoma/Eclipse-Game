<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Article;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ReviewController extends Controller
{
    public function store(ReviewRequest $request, Article $article): RedirectResponse
    {
        if ($article->status !== 'published') {
            abort(404);
        }

        if (Review::where('article_id', $article->id)->where('user_id', Auth::id())->exists()) {
            throw ValidationException::withMessages([
                'body' => 'Вы уже оценили этот материал. Один читатель — один отзыв.',
            ]);
        }

        $article->reviews()->create([
            'user_id' => Auth::id(),
            'rating' => $request->integer('rating'),
            'body' => $request->string('body'),
        ]);

        return redirect()->route('articles.show', $article)
            ->with('success', 'Отзыв опубликован. Спасибо, что делитесь впечатлением!');
    }
}
