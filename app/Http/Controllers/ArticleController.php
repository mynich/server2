<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use App\Models\Role;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Jobs\VeryLongJob;
use App\Events\ArticleCreated;
use App\Notifications\NewArticleNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Article::class, 'article');
    }

    public function index()
    {
        $page = request()->get('page', 1);

        $articles = Cache::remember(
            'articles_page_' . $page,
            3600,
            function () {
                return Article::latest()->paginate(6);
            }
        );

        return view('articles.index', compact('articles'));
    }

    public function show(Article $article)
    {
        $cachedArticle = Cache::rememberForever(
            'article_' . $article->id,
            function () use ($article) {
                return $article->load('comments.user');
            }
        );

        return view('articles.show', [
            'article' => $cachedArticle
        ]);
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

        $article = Article::create($data);

        $readers = User::whereHas('role', function ($query) {
            $query->where('name', Role::READER);
        })
        ->where('id', '!=', $request->user()->id)
        ->get();

        Notification::send(
            $readers,
            new NewArticleNotification($article)
        );

        VeryLongJob::dispatch($article);
        ArticleCreated::dispatch($article);

        Cache::flush();

        return redirect()
            ->route('articles.show', $article)
            ->with('status', 'Новость создана.');
    }

    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }

    public function update(
        UpdateArticleRequest $request,
        Article $article
    ) {
        $data = $request->safe()->only(['title', 'content']);

        if ($request->hasFile('image')) {
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }

            $data['image'] = $this->saveImage($request->file('image'));
        }

        $article->update($data);

        Cache::flush();

        return redirect()
            ->route('articles.show', $article)
            ->with('status', 'Новость обновлена.');
    }

    public function destroy(Article $article)
    {
        $article->delete();

        Cache::flush();

        return redirect()
            ->route('home')
            ->with('status', 'Новость удалена.');
    }

    private function saveImage($image): string
    {
        return $image->store('articles', 'public');
    }
}
