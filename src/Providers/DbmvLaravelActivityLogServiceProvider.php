<?php

namespace DBMV\LaravelActivityLog\Providers;

use Illuminate\Support\Facades\Request;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Model;
use DBMV\LaravelActivityLog\Observers\CrudObserver;

class DbmvLaravelActivityLogServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        //Config
        $this->publishes([
            __DIR__.'/../Config/dbmv-laravel-activity-log.php' => config_path('dbmv-laravel-activity-log.php'),
        ], 'dbmv-configs');

        //migrations
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        $this->publishes([
            __DIR__ . '/../Database/migrations' => database_path('migrations'),
        ], 'dbmv-migrations');

        //Models
        $this->publishes([
            __DIR__ . '/../../src/Models/ActivityLog.php'    => app_path('Models/ActivityLog.php'),
            __DIR__ . '/../../src/Models/RequestLog.php'     => app_path('Models/RequestLog.php'),
        ], 'dbmv-models');
    }

    public function register(): void
    {
        $this->commands([
            \DBMV\LaravelActivityLog\Commands\ActivityLogListCommand::class,
            \DBMV\LaravelActivityLog\Commands\ActivityLogPruneCommand::class,
            \DBMV\LaravelActivityLog\Commands\ActivityLogTestCommand::class,
            \DBMV\LaravelActivityLog\Commands\ActivityLogStatsCommand::class,
        ]);

        $this->mergeConfigFrom(__DIR__.'/../Config/dbmv-laravel-activity-log.php', 'dbmv-laravel-activity-log');
    }
}