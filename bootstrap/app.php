<?php

use App\Http\Middleware\EnsureAdmin;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => EnsureAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (AuthenticationException $exception, Request $request) {
            if (! $request->routeIs('comments.*') || $request->expectsJson()) {
                return null;
            }

            $intendedUrl = null;

            if ($request->routeIs('comments.store')) {
                $articleParam = $request->route('article');
                $article = $articleParam instanceof Article
                    ? $articleParam
                    : Article::where('slug', $articleParam)->first();

                if ($article !== null) {
                    $intendedUrl = route('articles.show', $article);
                }
            } elseif ($request->routeIs('comments.reply', 'comments.like')) {
                $commentParam = $request->route('comment');
                $comment = $commentParam instanceof Comment
                    ? $commentParam->loadMissing('article')
                    : Comment::with('article')->find($commentParam);

                if ($comment?->article !== null) {
                    $intendedUrl = route('articles.show', $comment->article);
                }
            }

            if ($intendedUrl !== null) {
                redirect()->setIntendedUrl($intendedUrl);

                return redirect()->route('login');
            }

            return redirect()->guest(route('login'));
        });
    })->create();
