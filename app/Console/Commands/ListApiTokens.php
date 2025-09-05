<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ApiToken;

class ListApiTokens extends Command
{
    protected $signature = 'api-token:list {userId?}';
    protected $description = 'List API tokens, optionally filtered by user ID';

    public function handle()
    {
        $query = ApiToken::with('user');
        if ($this->argument('userId')) {
            $query->where('user_id', $this->argument('userId'));
        }

        $tokens = $query->get(['id', 'user_id', 'name', 'last_used_at', 'created_at']);

        if ($tokens->isEmpty()) {
            $this->warn('No tokens found.');
            return 0;
        }

        $this->table(['ID', 'User ID', 'Name', 'Last Used', 'Created'], $tokens->toArray());
        return 0;
    }
}
