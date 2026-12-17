<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

Artisan::command('staff:add {name} {email}', function () {
    $password = $this->secret('Password, at least 12 characters. Leave it empty to get a random one') ?: Str::password(16, symbols: false);
    if (strlen($password) < 12) {
        return $this->error('That password is too short.');
    }
    User::updateOrCreate(['email' => $this->argument('email')], ['name' => $this->argument('name'), 'password' => $password]);
    $this->info("{$this->argument('email')} can sign in at ".route('staff.login')." with the password $password");
})->purpose('Make a staff account, or give an existing one a new password');
