<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VisitorKeyResolver
{
    public const COOKIE_NAME = 'portal_visitor';

    public const COOKIE_LIFETIME_MINUTES = 60 * 24 * 365;

    public static function for(Request $request): string
    {
        $user = $request->user();

        if ($user !== null) {
            return 'user:'.$user->getAuthIdentifier();
        }

        $visitorId = $request->cookie(self::COOKIE_NAME);

        if (! is_string($visitorId) || trim($visitorId) === '') {
            $visitorId = $request->attributes->get(self::COOKIE_NAME);

            if (! is_string($visitorId) || trim($visitorId) === '') {
                $visitorId = (string) Str::uuid();
                $request->attributes->set(self::COOKIE_NAME, $visitorId);
            }
        }

        return 'guest:'.$visitorId;
    }
}
