<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ApiToken extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'token_hash', 'abilities', 'last_used_at'];
    protected $casts = ['abilities' => 'array', 'last_used_at' => 'datetime'];

    public static function issue(int $userId, string $name, array $abilities = null): string
    {
        $plain = Str::random(80);
        static::create([
            'user_id' => $userId,
            'name' => $name,
            'token_hash' => hash('sha384', $plain),
            'abilities' => $abilities,
        ]);
        return $plain; // show once
    }

    public static function findValid(string $plain): ?self
    {
        $hash = hash('sha384', $plain);
        return static::where('token_hash', $hash)->first();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
