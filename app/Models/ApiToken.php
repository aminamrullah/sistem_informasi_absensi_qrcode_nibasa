<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ApiToken extends Model
{
    protected $table = 'tb_api_tokens';

    protected $fillable = [
        'user_id',
        'name',
        'token',
        'last_used_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'last_used_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Issue a new plaintext token and persist its SHA-256 hash.
     */
    public static function createTokenForUser(User $user, string $name = 'api-client'): string
    {
        $plainText = Str::random(48);

        self::create([
            'user_id' => $user->id,
            'name' => $name,
            'token' => hash('sha256', $plainText),
            'expires_at' => now()->addDays(30),
        ]);

        return $plainText;
    }
}
