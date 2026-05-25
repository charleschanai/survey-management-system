<?php

namespace App\Providers;

use App\Models\Survey;
use App\Models\Response;
use App\Policies\SurveyPolicy;
use App\Policies\ResponsePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Survey::class => SurveyPolicy::class,
        Response::class => ResponsePolicy::class,
    ];

    public function boot(): void
    {
        Gate::define('isSurveyer', function ($user) {
            return $user->isSurveyer();
        });
    }
}
