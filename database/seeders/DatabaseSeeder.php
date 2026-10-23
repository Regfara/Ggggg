<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Категории сайта «Научный прогресс»
        $tech = Category::create(['name' => 'Технологии', 'slug' => 'tech']);
        $medicine = Category::create(['name' => 'Медицина', 'slug' => 'medicine']);
        $space = Category::create(['name' => 'Космос', 'slug' => 'space']);

        // Тестовый журналист: логин journalist, пароль password
        $user = User::create(['login' => 'journalist', 'password' => 'password']);

        $articles = [
            [$tech, 'Квантовый компьютер на 1000 кубитов прошёл первые испытания', 'Учёные сообщили о стабильной работе системы в течение нескольких часов подряд. Это важный шаг к практическому применению квантовых вычислений.'],
            [$medicine, 'Ультразвук помогает доставлять лекарства точно к опухоли', 'Метод уменьшает побочные эффекты и снижает необходимую дозу препарата. Клинические испытания продолжатся в следующем году.'],
            [$space, 'Многоразовая ракета совершила двадцатый полёт', 'Первая ступень успешно вернулась на посадочную площадку после выведения спутников на орбиту.'],
            [$medicine, 'Вакцина нового типа защищает сразу от нескольких штаммов гриппа', 'Испытания третьей фазы показали высокую эффективность препарата у всех возрастных групп.'],
            [$space, 'Телескоп обнаружил воду в атмосфере далёкой экзопланеты', 'Планета находится в обитаемой зоне своей звезды на расстоянии 120 световых лет от Земли.'],
            [$tech, 'Новая языковая модель научилась проверять собственный код', 'Исследователи представили модель, которая тестирует написанный код перед тем, как выдать ответ.'],
        ];

        foreach ($articles as $i => [$category, $title, $body]) {
            $article = new Article([
                'title' => $title,
                'body' => $body,
                'category_id' => $category->id,
                'user_id' => $user->id,
                'is_published' => true,
            ]);
            // разные даты, чтобы была видна сортировка от новых к старым
            $article->created_at = now()->subDays(count($articles) - $i);
            $article->save();
        }
    }
}
