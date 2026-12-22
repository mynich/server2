<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Mail\ArticleCreatedMail;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Jobs\VeryLongJob;

class ArticleController extends Controller
{
    private const IMAGE_PREFIX = 'article_';

    public function __construct()
    {
        // index/show -> viewAny/view, create/store -> create, edit/update -> update, destroy -> delete
        $this->authorizeResource(Article::class, 'article');
    }

    /**
     * Список новостей с пагинацией (6 на страницу).
     */
    public function index()
    {
        $articles = Article::latest()->paginate(6);

        return view('articles.index', ['articles' => $articles]);
    }

    public function create()
    {
        return view('articles.create');
    }


    public function store(StoreArticleRequest $request)
    {
        $data = $request->safe()->only(['title', 'content']);

    if ($request->hasFile('image')) {
        $data['image'] = $this->saveImage($request->file('image'));
    }

    // Сохраняем статью в базе данных
    $article = Article::create($data);
    VeryLongJob::dispatch($article);

    return redirect()
    ->route('articles.show', $article)
    ->with('status', 'Новость создана.');

    // Находим модератора
    $moderator = User::whereHas('role', function ($query) {
        $query->where('name', Role::MODERATOR);
    })->first();

    // Отправляем письмо модератору
    if ($moderator) {
        Mail::to($moderator->email)
            ->send(new ArticleCreatedMail($article));
    }

    return redirect()
        ->route('articles.show', $article)
        ->with('status', 'Новость создана.');
    }
    
    public function show(Article $article)
    {
        $article->load('comments.user');

        return view('articles.show', ['article' => $article]);
    }

    public function edit(Article $article)
    {
        return view('articles.edit', ['article' => $article]);
    }

    public function update(UpdateArticleRequest $request, Article $article)
    {
        $data = $request->safe()->only(['title', 'content']);

        if ($request->hasFile('image')) {
            $this->deleteImage($article->image);
            $data['image'] = $this->saveImage($request->file('image'));
        }

        $article->update($data);

        return redirect()->route('articles.show', $article)->with('status', 'Новость обновлена.');
    }

    /**
     * Комментарии удаляются вместе со статьёй (cascadeOnDelete + событие deleting в модели).
     */
    public function destroy(Article $article)
    {
        $this->deleteImage($article->image);
        $article->delete();

        return redirect()->route('articles.index')->with('status', 'Новость удалена.');
    }

    private function saveImage(UploadedFile $file): string
    {
        $name = self::IMAGE_PREFIX . Str::uuid() . '.' . $file->extension();
        $file->move(public_path('images'), $name);

        return $name;
    }

    /**
     * Удаляем только загруженные через форму файлы, а не картинки-заготовки из public/images.
     */
    private function deleteImage(?string $name): void
    {
        if ($name && str_starts_with($name, self::IMAGE_PREFIX)) {
            File::delete(public_path('images/' . $name));
        }
    }
}
