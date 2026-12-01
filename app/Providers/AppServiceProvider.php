<?php

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\Agent;
use App\Models\AgentTask;
use App\Models\BackupArtifact;
use App\Models\BackupDatabaseSource;
use App\Models\BackupExclusion;
use App\Models\BackupRun;
use App\Models\BackupRunAttempt;
use App\Models\BackupSchedule;
use App\Models\BackupScheduleDestination;
use App\Models\BackupScheduleRule;
use App\Models\BackupScheduleVersion;
use App\Models\BackupSource;
use App\Models\BackupUpload;
use App\Models\DatabaseConnection;
use App\Models\StorageAccount;
use App\Models\User;
use App\Models\UserPreference;
use App\Observers\ActivityObserver;
use App\Policies\ActivityLogPolicy;
use App\Policies\AgentPolicy;
use App\Policies\BackupRunPolicy;
use App\Policies\BackupSchedulePolicy;
use App\Policies\DatabaseConnectionPolicy;
use App\Policies\StorageAccountPolicy;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        $this->configureDefaults();
        $this->registerPoliciesAndGates();
        $this->registerActivityObservers();
    }

    protected function registerPoliciesAndGates(): void
    {
        Gate::policy(Agent::class, AgentPolicy::class);
        Gate::policy(StorageAccount::class, StorageAccountPolicy::class);
        Gate::policy(DatabaseConnection::class, DatabaseConnectionPolicy::class);
        Gate::policy(BackupSchedule::class, BackupSchedulePolicy::class);
        Gate::policy(BackupRun::class, BackupRunPolicy::class);
        Gate::policy(ActivityLog::class, ActivityLogPolicy::class);

        Gate::define('access-client-area', fn (User $user): bool => $user->hasVerifiedEmail());
        Gate::define('connect-storage-account', fn (User $user): bool => $user->hasVerifiedEmail());
    }

    protected function registerActivityObservers(): void
    {
        $models = [
            Agent::class,
            StorageAccount::class,
            DatabaseConnection::class,
            BackupSchedule::class,
            BackupScheduleVersion::class,
            BackupSource::class,
            BackupDatabaseSource::class,
            BackupExclusion::class,
            BackupScheduleDestination::class,
            BackupScheduleRule::class,
            BackupRun::class,
            BackupRunAttempt::class,
            BackupArtifact::class,
            BackupUpload::class,
            AgentTask::class,
            User::class,
            UserPreference::class,
        ];

        foreach ($models as $model) {
            $model::observe(ActivityObserver::class);
        }
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
