<?php

namespace App\Providers;

use App\Models\Agent;
use App\Models\AgentTask;
use App\Models\BackupArtifact;
use App\Models\BackupExclusion;
use App\Models\BackupProfile;
use App\Models\BackupProfileDestination;
use App\Models\BackupProfileVersion;
use App\Models\BackupRun;
use App\Models\BackupRunAttempt;
use App\Models\BackupSchedule;
use App\Models\BackupSource;
use App\Models\BackupUpload;
use App\Models\StorageAccount;
use App\Models\User;
use App\Models\UserPreference;
use App\Observers\ActivityObserver;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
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
        $this->configureDefaults();
        $this->registerActivityObservers();
    }

    protected function registerActivityObservers(): void
    {
        $models = [
            Agent::class,
            StorageAccount::class,
            BackupProfile::class,
            BackupProfileVersion::class,
            BackupSource::class,
            BackupExclusion::class,
            BackupProfileDestination::class,
            BackupSchedule::class,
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
