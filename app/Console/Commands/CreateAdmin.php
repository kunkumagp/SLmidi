<?php

namespace App\\Console\\Commands;

use App\\Models\\User;
use Illuminate\\Console\\Command;
use Illuminate\\Support\\Str;

class CreateAdmin extends Command
{
    protected $signature = 'slmidi:make-admin';

    protected $description = 'Interactively create an SLmidi administrator account';

    public function handle(): int
    {
        $name = trim((string) $this->ask('Administrator name'));
        if ($name === '') {
            $this->components->error('The administrator name is required.');
            return self::FAILURE;
        }

        $email = Str::lower(trim((string) $this->ask('Administrator email')));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->components->error('Enter a valid email address.');
            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->components->error('An account with this email already exists. No account was changed.');
            return self::FAILURE;
        }

        $password = (string) $this->secret('Administrator password');
        if (strlen($password) < 12) {
            $this->components->error('The password must contain at least 12 characters.');
            return self::FAILURE;
        }

        $confirmation = (string) $this->secret('Confirm administrator password');
        if (! hash_equals($password, $confirmation)) {
            $this->components->error('The passwords do not match.');
            return self::FAILURE;
        }

        $admin = new User([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);
        $admin->forceFill(['role' => 'admin'])->save();

        $this->components->info('Administrator account created successfully.');
        $this->line('Login email: '.$email);

        return self::SUCCESS;
    }
}
