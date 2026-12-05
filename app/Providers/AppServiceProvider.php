<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('manage-course', function (User $user, Course $course): bool {
            return $user->role === 'admin'
                || $user->id === $course->user_id;
        });
    }
}
