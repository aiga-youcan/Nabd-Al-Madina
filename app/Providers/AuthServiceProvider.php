<?php

namespace App\Providers;

use App\Models\Department;
use App\Models\Incident;
use App\Models\Signalement;
use App\Policies\DepartmentPolicy;
use App\Policies\IncidentPolicy;
use App\Policies\SignalementPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Department::class => DepartmentPolicy::class,
        Incident::class => IncidentPolicy::class,
        Signalement::class => SignalementPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
