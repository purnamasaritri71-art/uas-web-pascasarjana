<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Seminar;
use App\Models\StudyProgram;
use App\Models\User;
use App\Policies\AnnouncementPolicy;
use App\Policies\FacilityPolicy;
use App\Policies\NewsPolicy;
use App\Policies\SeminarPolicy;
use App\Policies\StudyProgramPolicy;
use App\Policies\UserPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::before(fn (User $user, string $ability): ?bool => $user->isAdmin() ? true : null);

        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(News::class, NewsPolicy::class);
        Gate::policy(Announcement::class, AnnouncementPolicy::class);
        Gate::policy(Seminar::class, SeminarPolicy::class);
        Gate::policy(StudyProgram::class, StudyProgramPolicy::class);
        Gate::policy(Facility::class, FacilityPolicy::class);

        RateLimiter::for('login', function (Request $request): Limit {
            $key = Str::lower(trim((string) $request->input('email'))).'|'.$request->ip();

            return Limit::perMinute(5)->by($key);
        });
    }
}
