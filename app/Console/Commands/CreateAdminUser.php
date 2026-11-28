<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'jafro:create-admin {--name=} {--email=}';
    protected $description = 'Create or update a Jafro website administrator';

    public function handle()
    {
        $name = $this->option('name') ?: $this->ask('Administrator name');
        $email = $this->option('email') ?: $this->ask('Administrator email');
        $password = $this->secret('Password (minimum 12 characters)');
        $confirmation = $this->secret('Confirm password');

        if (strlen((string) $password) < 12 || $password !== $confirmation) {
            $this->error('Passwords must match and contain at least 12 characters.');
            return 1;
        }

        User::updateOrCreate(['email' => $email], ['name' => $name, 'password' => Hash::make($password)]);
        $this->info('Administrator account is ready.');
        return 0;
    }
}
