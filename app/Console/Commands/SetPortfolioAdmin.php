<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SetPortfolioAdmin extends Command
{
    protected $signature = 'portfolio:admin {email : Email of an existing account} {--revoke : Remove admin access}';

    protected $description = 'Grant or revoke portfolio content management access for an existing user';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Account not found. Register an account first.');

            return self::FAILURE;
        }

        $user->is_admin = ! $this->option('revoke');
        $user->save();
        $this->info($user->is_admin ? 'Portfolio admin access granted.' : 'Portfolio admin access revoked.');

        return self::SUCCESS;
    }
}
