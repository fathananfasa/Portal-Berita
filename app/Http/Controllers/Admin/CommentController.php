<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(): View
    {
        $comments = Comment::with(['article', 'user', 'parent'])
            ->withCount(['likes', 'replies'])
            ->latest('created_at')
            ->latest('id')
            ->paginate(15);

        return view('admin.comments.index', [
            'comments' => $comments,
        ]);
    }

    public function hide(Comment $comment): RedirectResponse
    {
        $comment->update([
            'is_hidden' => true,
        ]);

        return redirect()
            ->route('admin.comments.index')
            ->with('status', 'Komentar berhasil disembunyikan.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return redirect()
            ->route('admin.comments.index')
            ->with('status', 'Komentar beserta balasannya berhasil dihapus.');
    }
}
