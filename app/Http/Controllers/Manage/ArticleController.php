<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\ArticleRequest;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        return view('manage.articles.index', [
            'articles' => Article::with(['category', 'author'])->withAvg('reviews', 'rating')->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('manage.articles.create', $this->formData());
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('category_id');
        $data['category_id'] = $request->integer('category_id');
        $data['user_id'] = Auth::id();
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        $article = Article::create($data);

        return redirect()->route('manage.articles.edit', $article)->with('success', 'Материал создан и сохранён.');
    }

    public function edit(Article $article): View
    {
        return view('manage.articles.edit', array_merge($this->formData(), compact('article')));
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $data = $request->safe()->except('category_id');
        $data['category_id'] = $request->integer('category_id');
        $data['slug'] = $this->uniqueSlug($data['title'], $article);
        $data['published_at'] = $data['status'] === 'published'
            ? ($article->published_at ?? now())
            : null;

        $article->update($data);

        return back()->with('success', 'Изменения сохранены.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('manage.articles.index')->with('success', 'Материал удалён.');
    }

    private function formData(): array
    {
        return [
            'categories' => Category::orderBy('name')->get(),
            'covers' => Article::COVERS,
        ];
    }

    private function uniqueSlug(string $title, ?Article $except = null): string
    {
        $base = Str::slug($title) ?: 'article';
        $slug = $base;
        $suffix = 2;

        while (Article::where('slug', $slug)
            ->when($except, fn ($query) => $query->whereKeyNot($except->id))
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
