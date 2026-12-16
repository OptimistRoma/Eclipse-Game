<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Proposal;
use App\Models\ProposalVote;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            'news' => ['Новости', 'События игровой индустрии, анонсы и важные обновления.'],
            'reviews' => ['Обзоры', 'Впечатления от игр и взгляд на них после обновлений.'],
            'guides' => ['Гайды', 'Практические советы без лишней воды и обязательной меты.'],
            'industry' => ['Индустрия', 'Как создаются игры и почему студии принимают свои решения.'],
        ])->mapWithKeys(function (array $data, string $slug) {
            $category = Category::create([
                'name' => $data[0], 'slug' => $slug, 'description' => $data[1],
            ]);
            return [$slug => $category];
        });

        $admin = User::create([
            'name' => 'Артём Волков', 'email' => 'admin@eclipse.test',
            'password' => 'Admin12345', 'role' => 'admin',
            'bio' => 'Главный администратор Eclipse Game.',
        ]);
        $editor = User::create([
            'name' => 'Мира Соколова', 'email' => 'editor@eclipse.test',
            'password' => 'Editor12345', 'role' => 'editor',
            'bio' => 'Редактор отдела обзоров. Любит иммерсивные симуляторы и разговоры о дизайне уровней.',
        ]);
        $reader = User::create([
            'name' => 'Егор', 'email' => 'reader@eclipse.test',
            'password' => 'Reader12345', 'role' => 'user',
            'bio' => 'Играю в RPG, иногда пишу о маленьких деталях больших миров.',
        ]);
        $secondReader = User::create([
            'name' => 'Лера Pixel', 'email' => 'lera@eclipse.test',
            'password' => 'Reader12345', 'role' => 'user',
            'bio' => 'Ищу необычные инди и уютные кооперативные игры.',
        ]);
        $thirdReader = User::create([
            'name' => 'Northstar', 'email' => 'north@eclipse.test',
            'password' => 'Reader12345', 'role' => 'user',
        ]);

        foreach (require database_path('data/articles.php') as $item) {
            Article::create([
                'category_id' => $categories[$item['category']]->id,
                'user_id' => $editor->id,
                'title' => $item['title'],
                'slug' => Str::slug($item['title']),
                'excerpt' => $item['excerpt'],
                'content' => $item['content'],
                'cover_path' => $item['cover_path'],
                'status' => 'published',
                'published_at' => now()->subDays($item['days_ago'])->setTime(12, 0),
                'views' => $item['views'],
            ]);
        }

        $articles = Article::orderBy('id')->get();
        $reviewSets = [
            [$reader, 5, 'Особенно точно сказано про темп. На повторном прохождении город действительно воспринимается цельнее.'],
            [$secondReader, 4, 'Хороший повод начать заново. Больше всего понравился разбор разных стилей развития.'],
            [$thirdReader, 5, 'Наконец-то материал не сводится к перечислению патчей, а объясняет ощущение от игры.'],
        ];
        foreach ($reviewSets as $index => [$user, $rating, $body]) {
            Review::create([
                'article_id' => $articles[$index % $articles->count()]->id,
                'user_id' => $user->id, 'rating' => $rating, 'body' => $body,
            ]);
        }
        Review::create([
            'article_id' => $articles[1]->id, 'user_id' => $reader->id, 'rating' => 5,
            'body' => 'Совет про запасной тип урона очень пригодился. Статья короткая, но по делу.',
        ]);

        $proposals = collect([
            [
                'user_id' => $reader->id, 'status' => 'pending',
                'title' => 'Как звук помогает ориентироваться в хоррорах без карты',
                'summary' => 'Хочу разобрать игры, где шаги, радиопомехи и эхо заменяют интерфейс и становятся частью навигации.',
                'body' => "Предлагаю материал о звуковом дизайне как способе навигации. Сравню несколько хорроров, разберу конкретные сцены и покажу, почему отказ от маркеров делает пространство понятнее, а не сложнее. Отдельно затрону доступность и настройки субтитров для звуковых сигналов.",
            ],
            [
                'user_id' => $secondReader->id, 'status' => 'in_progress', 'reviewer_id' => $admin->id,
                'title' => 'Уютный кооператив: почему совместные ошибки веселее победы',
                'summary' => 'Материал о кооперативных играх, где смешные провалы важнее идеально выполненного плана.',
                'body' => "На примере нескольких кооперативных игр хочу поговорить о механиках, которые специально оставляют место для ошибок. Важно не просто составить список, а объяснить, как общая ответственность, ограниченная информация и смешная физика помогают даже неопытным игрокам чувствовать себя частью команды.",
                'moderation_note' => 'Тема принята в работу. Добавьте сравнение локального и сетевого кооператива.',
            ],
            [
                'user_id' => $thirdReader->id, 'status' => 'approved', 'reviewer_id' => $admin->id,
                'title' => 'Маленькие RPG с большими последствиями решений',
                'summary' => 'Подборка и анализ компактных RPG, где один разговор меняет финал целого района.',
                'body' => "Идея материала — показать, что масштаб последствий не зависит от длины кампании. Выберу четыре компактные RPG, сравню способы фиксации выбора и объясню, почему локальная история иногда вызывает более сильную привязанность, чем спасение вселенной.",
                'moderation_note' => 'Отличная тема. После публикации текста заявка будет связана с материалом.',
            ],
            [
                'user_id' => $reader->id, 'status' => 'rejected', 'reviewer_id' => $admin->id,
                'title' => 'Лучшие игры всех времён',
                'summary' => 'Хочу написать список самых лучших игр, которые всем обязательно понравятся.',
                'body' => "Планирую собрать двадцать известных игр и коротко рассказать о каждой. Список будет основан на личных впечатлениях, рейтингах и популярности. Предлагаю не ограничивать материал одним жанром или поколением платформ.",
                'moderation_note' => 'Теме нужен более точный угол. Попробуйте выбрать одну механику или эпоху и добавьте собственные критерии отбора.',
            ],
        ])->map(fn (array $data) => Proposal::create(array_merge([
            'reviewed_at' => ($data['status'] ?? 'pending') !== 'pending' ? now() : null,
        ], $data)));

        foreach ([$reader, $secondReader, $thirdReader, $editor] as $voter) {
            foreach ($proposals->take(3) as $proposal) {
                if ($proposal->user_id !== $voter->id) {
                    ProposalVote::create(['proposal_id' => $proposal->id, 'user_id' => $voter->id]);
                }
            }
        }
    }
}
