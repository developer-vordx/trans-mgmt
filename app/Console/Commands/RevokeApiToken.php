<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ApiToken;

class RevokeApiToken extends Command
{
    protected $signature = 'api-token:revoke {tokenId}';
    protected $description = 'Revoke an API token by ID';

    public function handle()
    {
        $tokenId = (int) $this->argument('tokenId');
        $token = ApiToken::find($tokenId);

        if (! $token) {
            $this->error("Token ID {$tokenId} not found.");
            return 1;
        }

        $token->delete();
        $this->info("Token ID {$tokenId} revoked.");
        return 0;
    }
}
