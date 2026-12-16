<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManagementCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): User
    {
        return User::where('email', 'admin@eclipse.test')->firstOrFail();
    }

    public function test_admin_can_create_edit_and_delete_category(): void
    {
        $this->actingAs($this->admin())->post('/manage/categories', [
            'name' => 'Инди', 'slug' => 'indie', 'description' => 'Независимые игры и их авторы.',
        ])->assertRedirect(route('manage.categories.index'));
        $category = Category::where('slug', 'indie')->firstOrFail();

        $this->actingAs($this->admin())->put(route('manage.categories.update', $category), [
            'name' => 'Инди и эксперименты', 'slug' => 'indie', 'description' => 'Малые команды и необычные механики.',
        ])->assertRedirect(route('manage.categories.index'));
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Инди и эксперименты']);

        $this->actingAs($this->admin())->delete(route('manage.categories.destroy', $category))
            ->assertRedirect(route('manage.categories.index'));
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_edit_and_delete_article(): void
    {
        $article = Article::firstOrFail();
        $payload = [
            'title' => 'Обновлённый заголовок редакционного материала',
            'category_id' => $article->category_id,
            'excerpt' => $article->excerpt,
            'content' => $article->content,
            'cover_path' => $article->cover_path,
            'status' => 'published',
        ];

        $this->actingAs($this->admin())->put(route('manage.articles.update', $article), $payload)
            ->assertRedirect();
        $article->refresh();
        $this->assertSame('Обновлённый заголовок редакционного материала', $article->title);

        $this->actingAs($this->admin())->delete(route('manage.articles.destroy', $article))
            ->assertRedirect(route('manage.articles.index'));
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_editor_cannot_delete_article(): void
    {
        $editor = User::where('email', 'editor@eclipse.test')->firstOrFail();
        $article = Article::firstOrFail();
        $this->actingAs($editor)->delete(route('manage.articles.destroy', $article))->assertForbidden();
        $this->assertDatabaseHas('articles', ['id' => $article->id]);
    }

    public function test_admin_can_edit_and_delete_regular_user(): void
    {
        $user = User::create([
            'name' => 'Временный редактор', 'email' => 'temporary@example.com',
            'password' => 'Temporary123', 'role' => 'user',
        ]);

        $this->actingAs($this->admin())->put(route('manage.users.update', $user), [
            'name' => 'Временный редактор', 'email' => 'temporary@example.com', 'role' => 'editor',
            'bio' => 'Проверка назначения роли.', 'password' => '', 'password_confirmation' => '',
        ])->assertRedirect(route('manage.users.index'));
        $this->assertDatabaseHas('users', ['id' => $user->id, 'role' => 'editor']);

        $this->actingAs($this->admin())->delete(route('manage.users.destroy', $user))
            ->assertRedirect(route('manage.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_reader_updates_own_profile(): void
    {
        $reader = User::where('email', 'reader@eclipse.test')->firstOrFail();
        $this->actingAs($reader)->patch('/profile', [
            'name' => 'Егор Eclipse', 'email' => 'reader@eclipse.test',
            'bio' => 'Пишу о дизайне уровней.', 'password' => '', 'password_confirmation' => '',
        ])->assertRedirect(route('cabinet'));
        $this->assertDatabaseHas('users', ['id' => $reader->id, 'name' => 'Егор Eclipse']);
    }

    public function test_draft_is_hidden_from_guests_but_available_to_editor_preview(): void
    {
        $article = Article::firstOrFail();
        $article->update(['status' => 'draft', 'published_at' => null]);
        $this->get(route('articles.show', $article))->assertNotFound();
        $editor = User::where('email', 'editor@eclipse.test')->firstOrFail();
        $this->actingAs($editor)->get(route('articles.show', $article))->assertOk()->assertSee('Черновик виден только редакции');
    }
}
