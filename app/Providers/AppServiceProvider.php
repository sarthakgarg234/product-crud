<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use App\Models\Activity;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::define('manage-users', fn (User $user) => $user->is_admin);
        
        Event::listen(Registered::class, fn ($e) =>
            Activity::log('auth.registered', null, [], 'Account created', $e->user->id));

        Event::listen(Login::class, fn ($e) =>
            Activity::log('auth.login', null, [], 'Logged in', $e->user->id));

        Event::listen(Logout::class, fn ($e) =>
            $e->user && Activity::log('auth.logout', null, [], 'Logged out', $e->user->id));

        // Kisi ne aapke email se galat password try kiya
        Event::listen(Failed::class, fn ($e) =>
            $e->user && Activity::log('auth.failed', null, [], 'Failed login attempt', $e->user->id));

        Event::listen(Verified::class, fn ($e) =>
            Activity::log('auth.verified', null, [], 'Email verified', $e->user->id));

        Event::listen(PasswordReset::class, fn ($e) =>
            Activity::log('auth.password_reset', null, [], 'Password reset via email link', $e->user->id));
            
        Blade::directive('money', function ($expression) {
            return '<?php echo e(\App\Support\Settings::money(' . $expression . ')); ?>';
        });
    }
}