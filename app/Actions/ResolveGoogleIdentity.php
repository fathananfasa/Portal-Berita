<?php

namespace App\Actions;

use App\Models\User;

class ResolveGoogleIdentity
{
    /**
     * Resolve an incoming Google OAuth identity against existing users.
     *
     * @return array{status: 'new'|'verify'|'linked', userId: ?int, googleId: string, email: string, name: string}
     */
    public function resolve(string $providerId, string $email, string $name): array
    {
        $linkedUser = User::query()->where('google_id', $providerId)->first();

        if ($linkedUser !== null) {
            return [
                'status' => 'linked',
                'userId' => $linkedUser->id,
                'googleId' => $providerId,
                'email' => $email,
                'name' => $name,
            ];
        }

        $existingByEmail = User::query()->where('email', $email)->first();

        if ($existingByEmail !== null) {
            return [
                'status' => 'verify',
                'userId' => $existingByEmail->id,
                'googleId' => $providerId,
                'email' => $email,
                'name' => $name,
            ];
        }

        return [
            'status' => 'new',
            'userId' => null,
            'googleId' => $providerId,
            'email' => $email,
            'name' => $name,
        ];
    }
}
