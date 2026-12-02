<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q'));

        $comments = Comment::with(['article', 'user', 'parent'])
            ->withCount(['likes', 'replies'])
            ->when($status === 'hidden', fn ($query) => $query->where('is_hidden', true))
            ->when($status === 'active', fn ($query) => $query->where('is_hidden', false))
            ->when($search !== '', fn ($query) => $query->where('body', 'like', "%{$search}%"))
            ->latest('created_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => Comment::count(),
            'active' => Comment::where('is_hidden', false)->count(),
            'hidden' => Comment::where('is_hidden', true)->count(),
        ];

        return view('admin.comments.index', [
            'comments' => $comments,
            'counts' => $counts,
            'status' => $status,
            'search' => $search,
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
