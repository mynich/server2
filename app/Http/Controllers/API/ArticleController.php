<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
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
            fn () => Article::latest()->paginate(6)
        );

        return response()->json($articles);
    }

    public function show(Article $article)
    {
        $cachedArticle = Cache::rememberForever(
            'article_' . $article->id,
            fn () => $article->load('comments.user')
        );

        return response()->json($cachedArticle);
    }

    public function store(StoreArticleRequest $request)
    {
        $data = $request->safe()->only(['title', 'content']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('articles', 'public');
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

        return response()->json([
            'message' => 'Новость создана.',
            'article' => $article,
        ], 201);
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

            $data['image'] = $request->file('image')
                ->store('articles', 'public');
        }

        $article->update($data);

        Cache::flush();

        return response()->json([
            'message' => 'Новость обновлена.',
            'article' => $article,
        ]);
    }

    public function destroy(Article $article)
    {
        $article->delete();

        Cache::flush();

        return response()->json([
            'message' => 'Новость удалена.',
        ]);
    }
}
