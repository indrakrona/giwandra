<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('cms:admin {email} {--name=Admin} {--password=} {--if-missing : Do nothing if the account already exists}', function (string $email) {
    if ($this->option('if-missing') && User::where('email', $email)->exists()) {
        $this->info("CMS account {$email} already exists.");

        return 0;
    }
    $password = $this->option('password') ?: $this->secret('Password (at least 10 characters)');
    if (strlen((string) $password) < 10) {
        $this->error('Use at least 10 characters.');

        return 1;
    }
    $user = User::updateOrCreate(['email' => $email], ['name' => $this->option('name'), 'password' => $password]);
    $this->info("CMS account ready: {$user->email}. Sign in at ".url('/admin'));
})->purpose('Create or reset a CMS admin account');

Artisan::command('cms:prune-analytics {--months=25}', function () {
    $n = \App\Models\PageView::where('created_at', '<', now()->subMonths((int) $this->option('months')))->delete();
    $this->info("Removed {$n} old page views.");
})->purpose('Delete built-in analytics older than the retention period');

\Illuminate\Support\Facades\Schedule::command('cms:prune-analytics')->monthly();
