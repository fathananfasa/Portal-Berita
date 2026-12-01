<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function store(Article $article, StoreCommentRequest $request): RedirectResponse
    {
        abort_unless($article->isPublished(), 404);

        $article->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $request->validated('body'),
        ]);

        return redirect()->route('articles.show', $article);
    }

    public function reply(Comment $comment, StoreCommentRequest $request): RedirectResponse
    {
        if ($comment->isHidden()) {
            abort(403);
        }

        $comment->loadMissing('article');
        abort_unless($comment->article?->isPublished(), 404);

        Comment::create([
            'article_id' => $comment->article_id,
            'user_id' => $request->user()->id,
            'parent_id' => $comment->id,
            'body' => $request->validated('body'),
        ]);

        return redirect()->route('articles.show', $comment->article);
    }

    public function like(Comment $comment): RedirectResponse
    {
        if ($comment->isHidden()) {
            abort(403);
        }

        $comment->loadMissing('article');
        abort_unless($comment->article?->isPublished(), 404);

        $userId = (int) auth()->id();

        $existingLike = $comment->likes()->where('user_id', $userId)->first();

        if ($existingLike) {
            $existingLike->delete();
        } else {
            $comment->likes()->firstOrCreate([
                'user_id' => $userId,
            ]);
        }

        return redirect()->route('articles.show', $comment->article);
    }
}
