<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\ApiToken;

class IssueApiToken extends Command
{
    protected $signature = 'api-token:issue {userId} {name=default}';
    protected $description = 'Issue a new API token for a user';

    public function handle()
    {
        $userId = (int) $this->argument('userId');
        $name = $this->argument('name');

        if (! User::find($userId)) {
            $this->error("User ID {$userId} not found.");
            return 1;
        }

        $plain = ApiToken::issue($userId, $name);
        $this->info("Token issued for user {$userId}");
        $this->line("Token: {$plain} (store this safely, displayed only once)");
        return 0;
    }
}
