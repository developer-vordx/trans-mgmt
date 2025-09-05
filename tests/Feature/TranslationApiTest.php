<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\ApiToken;

class TranslationApiTest extends TestCase
{
    use RefreshDatabase;

    protected function authHeaders(): array
    {
        // Directly issue a token without requiring a User model
        $token = ApiToken::create([
            'name'  => 'test',
            'token' => bin2hex(random_bytes(16)),
        ]);

        return ['Authorization' => 'Bearer ' . $token->token];
    }

    public function test_store_and_export(): void
    {
        $h = $this->authHeaders();

        // Store a translation
        $this->postJson('/api/translations', [
            'key'     => 'app.hello',
            'locale'  => 'en',
            'content' => 'Hello',
            'tags'    => ['web'],
        ], $h)->assertCreated();

        // Export and verify JSON contains the translation
        $this->getJson('/api/export?locale=en', $h)
            ->assertOk()
            ->assertJsonFragment(['app.hello' => 'Hello']);
    }

    public function test_unauthenticated_is_blocked(): void
    {
        // Should reject requests without Authorization header
        $this->getJson('/api/translations')->assertStatus(401);
    }
}
