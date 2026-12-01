<?php

namespace App\Listeners;

use App\Models\ArticleView;
use App\Services\VisitorKeyResolver;
use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;

class MergeGuestViews
{
    public function handle(Login $event, ?Request $request = null): void
    {
        $request ??= request();
        $visitorCookie = $request->cookie(VisitorKeyResolver::COOKIE_NAME);

        if (! is_string($visitorCookie) || trim($visitorCookie) === '') {
            return;
        }

        ArticleView::query()
            ->where('visitor_key', 'guest:'.$visitorCookie)
            ->where('viewed_at', '>=', now()->subDay())
            ->update([
                'visitor_key' => 'user:'.$event->user->getAuthIdentifier(),
            ]);
    }
}
