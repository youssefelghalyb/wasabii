<?php

namespace Modules\Core\Providers;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Route;
use Modules\Core\Console\MarkOverdueInvoices;
use Modules\Core\Http\Middleware\EnsureRole;
use Nwidart\Modules\Support\ModuleServiceProvider;

class CoreServiceProvider extends ModuleServiceProvider
{
    protected string $name = 'Core';

    protected string $nameLower = 'core';

    /** @var string[] */
    protected array $commands = [
        MarkOverdueInvoices::class,
    ];

    /** @var string[] */
    protected array $providers = [
        EventServiceProvider::class,
        RouteServiceProvider::class,
    ];

    public function register(): void
    {
        parent::register();

        require_once module_path($this->name, 'app/Support/helpers.php');
    }

    public function boot(): void
    {
        parent::boot();

        Route::aliasMiddleware('role', EnsureRole::class);
    }

    protected function configureSchedules(Schedule $schedule): void
    {
        $schedule->command('wasabii:mark-overdue')->dailyAt('06:00');
    }
}
