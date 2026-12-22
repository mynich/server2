<?php

namespace App\Http\Middleware;

use App\Models\ArticleView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackArticleViews
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->routeIs('articles.show')) {
            $article = $request->route('article');

            if ($article instanceof \App\Models\Article) {
                ArticleView::create([
                    'article_id' => $article->id,
                    'url' => $request->fullUrl(),
                ]);
            }
        }

        return $response;
    }
}
