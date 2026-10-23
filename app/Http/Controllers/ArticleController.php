<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // Главная: все опубликованные статьи, от новых к старым, с пагинацией
    public function index()
    {
        $articles = Article::published()
            ->with(['category', 'user'])
            ->latest()
            ->paginate(6);

        $categories = Category::all();

        return view('index', compact('articles', 'categories'));
    }

    // Категория: статьи только одной категории.
    // По умолчанию открывается «Технологии», но через адрес /category/{slug}
    // можно открыть любую категорию — раздел легко расширить до списка всех категорий.
    public function category(string $slug = 'tech')
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $articles = $category->articles()
            ->published()
            ->with(['category', 'user'])
            ->latest()
            ->paginate(6);

        $categories = Category::all();

        return view('category', compact('category', 'articles', 'categories'));
    }

    // Журналист: форма новой статьи и список своих статей
    public function create(Request $request)
    {
        return view('journalist', [
            'article' => null,
            'categories' => Category::all(),
            'myArticles' => $request->user()->articles()->with('category')->latest()->get(),
        ]);
    }

    // Сохранение новой статьи в базу данных
    public function store(Request $request)
    {
        $data = $this->validateArticle($request);
        $data['user_id'] = $request->user()->id;
        $data['is_published'] = ! $request->boolean('draft');

        Article::create($data);

        return redirect()->route('journalist')
            ->with('success', $data['is_published'] ? 'Статья опубликована.' : 'Черновик сохранён.');
    }

    // Форма редактирования своей статьи
    public function edit(Request $request, Article $article)
    {
        abort_if($article->user_id != $request->user()->id, 403);

        return view('journalist', [
            'article' => $article,
            'categories' => Category::all(),
            'myArticles' => $request->user()->articles()->with('category')->latest()->get(),
        ]);
    }

    // Сохранение изменений статьи
    public function update(Request $request, Article $article)
    {
        abort_if($article->user_id != $request->user()->id, 403);

        $data = $this->validateArticle($request);
        $data['is_published'] = ! $request->boolean('draft');

        $article->update($data);

        return redirect()->route('journalist')->with('success', 'Статья обновлена.');
    }

    // Админ: пока только вёрстка, статьи выводятся из базы данных
    public function admin()
    {
        $articles = Article::with(['category', 'user'])->latest()->get();

        return view('admin', compact('articles'));
    }

    private function validateArticle(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'body' => ['required', 'string'],
        ], [
            'title.required' => 'Введите заголовок.',
            'title.max' => 'Заголовок не должен быть длиннее 255 символов.',
            'category_id.required' => 'Выберите категорию.',
            'category_id.exists' => 'Такой категории нет.',
            'body.required' => 'Введите текст статьи.',
        ]);
    }
}
