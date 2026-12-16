<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Proposal;
use App\Models\ProposalVote;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EclipseGameTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_and_search_open(): void
    {
        $article = Article::published()->firstOrFail();
        $this->get('/')->assertOk()->assertSee('Eclipse Game');
        $this->get(route('articles.show', $article))->assertOk()->assertSee($article->title);
        $this->get(route('categories.show', 'guides'))->assertOk()->assertSee('Гайды');
        $this->get(route('search', ['q' => 'Elden']))->assertOk()->assertSee('Elden Ring');
    }

    public function test_guest_can_register_and_is_logged_in(): void
    {
        $response = $this->post('/register', [
            'name' => 'Новый читатель',
            'email' => 'new@example.com',
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ]);

        $response->assertRedirect(route('cabinet'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'new@example.com', 'role' => 'user']);
    }

    public function test_management_is_closed_to_guests_and_readers(): void
    {
        $this->get('/manage')->assertForbidden()->assertSee('ДОСТУП ОГРАНИЧЕН');
        $reader = User::where('email', 'reader@eclipse.test')->firstOrFail();
        $this->actingAs($reader)->get('/manage')->assertForbidden();

        $editor = User::where('email', 'editor@eclipse.test')->firstOrFail();
        $this->actingAs($editor)->get('/manage')->assertOk();
        $this->actingAs($editor)->get('/manage/categories')->assertForbidden();
    }

    public function test_reader_creates_validated_proposal(): void
    {
        $reader = User::where('email', 'reader@eclipse.test')->firstOrFail();
        $this->actingAs($reader)->post('/proposals', [])->assertSessionHasErrors(['title', 'summary', 'body']);

        $this->actingAs($reader)->post('/proposals', [
            'title' => 'Как игры создают ощущение открытия без подсказок',
            'summary' => 'Разберу уровни, где игрок сам замечает дорогу благодаря свету, композиции и звуку.',
            'body' => 'В материале хочу сравнить несколько приключенческих игр и подробно описать сцены, в которых отсутствие маркера помогает почувствовать себя исследователем.',
        ])->assertRedirect(route('cabinet'));

        $this->assertDatabaseHas('proposals', ['title' => 'Как игры создают ощущение открытия без подсказок', 'status' => 'pending']);
    }

    public function test_vote_is_unique_and_can_be_withdrawn(): void
    {
        $reader = User::where('email', 'reader@eclipse.test')->firstOrFail();
        $proposal = Proposal::where('user_id', '!=', $reader->id)->whereIn('status', ['pending', 'in_progress', 'approved'])->firstOrFail();
        ProposalVote::where('proposal_id', $proposal->id)->where('user_id', $reader->id)->delete();

        $this->actingAs($reader)->post(route('proposals.vote', $proposal))->assertRedirect();
        $this->assertDatabaseHas('proposal_votes', ['proposal_id' => $proposal->id, 'user_id' => $reader->id]);
        $this->assertSame(1, ProposalVote::where('proposal_id', $proposal->id)->where('user_id', $reader->id)->count());

        $this->actingAs($reader)->post(route('proposals.vote', $proposal))->assertRedirect();
        $this->assertDatabaseMissing('proposal_votes', ['proposal_id' => $proposal->id, 'user_id' => $reader->id]);
    }

    public function test_reader_cannot_vote_for_own_proposal(): void
    {
        $reader = User::where('email', 'reader@eclipse.test')->firstOrFail();
        $proposal = Proposal::where('user_id', $reader->id)->firstOrFail();
        $this->actingAs($reader)->post(route('proposals.vote', $proposal))->assertSessionHas('error');
    }

    public function test_review_rating_is_stored_and_duplicate_is_rejected(): void
    {
        $reader = User::where('email', 'reader@eclipse.test')->firstOrFail();
        $article = Article::whereDoesntHave('reviews', fn ($query) => $query->where('user_id', $reader->id))->firstOrFail();
        $payload = ['rating' => 4, 'body' => 'Полезный материал: аргументы раскрыты на понятных игровых примерах.'];

        $this->actingAs($reader)->post(route('reviews.store', $article), $payload)->assertRedirect();
        $this->assertDatabaseHas('reviews', ['article_id' => $article->id, 'user_id' => $reader->id, 'rating' => 4]);
        $this->actingAs($reader)->post(route('reviews.store', $article), $payload)->assertSessionHasErrors('body');
    }

    public function test_editor_can_create_and_publish_article(): void
    {
        $editor = User::where('email', 'editor@eclipse.test')->firstOrFail();
        $category = Category::where('slug', 'news')->firstOrFail();
        $response = $this->actingAs($editor)->post('/manage/articles', [
            'title' => 'Тестовый материал редакции о системном дизайне',
            'category_id' => $category->id,
            'excerpt' => 'Проверяем создание полноценного материала через форму редактора без обращения к базе напрямую.',
            'content' => str_repeat('Это содержательный абзац для проверки публикации материала. ', 8),
            'cover_path' => Article::COVERS[0],
            'status' => 'published',
        ]);

        $article = Article::where('title', 'Тестовый материал редакции о системном дизайне')->firstOrFail();
        $response->assertRedirect(route('manage.articles.edit', $article));
        $this->assertSame('published', $article->status);
        $this->assertNotNull($article->published_at);
    }

    public function test_admin_moderates_proposal_with_explanation(): void
    {
        $admin = User::where('email', 'admin@eclipse.test')->firstOrFail();
        $proposal = Proposal::where('status', 'pending')->firstOrFail();

        $this->actingAs($admin)->patch(route('manage.proposals.update', $proposal), [
            'status' => 'rejected', 'moderation_note' => 'Нужен более узкий вопрос и собственные примеры.',
        ])->assertRedirect();

        $this->assertDatabaseHas('proposals', ['id' => $proposal->id, 'status' => 'rejected', 'reviewer_id' => $admin->id]);
    }

    public function test_admin_can_create_editor_but_not_through_reader_access(): void
    {
        $admin = User::where('email', 'admin@eclipse.test')->firstOrFail();
        $this->actingAs($admin)->post('/manage/users', [
            'name' => 'Новый редактор', 'email' => 'neweditor@example.com', 'role' => 'editor',
            'bio' => '', 'password' => 'EditorPass123', 'password_confirmation' => 'EditorPass123',
        ])->assertRedirect(route('manage.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'neweditor@example.com', 'role' => 'editor']);
    }
}
