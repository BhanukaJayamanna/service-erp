<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use App\Helpers\CurrencyHelper;
use App\Models\JobCard;
use App\Observers\JobCardObserver;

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
        // Register model observers
        JobCard::observe(JobCardObserver::class);
        
        // Register middleware aliases
        $router = $this->app['router'];
        $router->aliasMiddleware('role', \Spatie\Permission\Middleware\RoleMiddleware::class);
        $router->aliasMiddleware('permission', \Spatie\Permission\Middleware\PermissionMiddleware::class);
        $router->aliasMiddleware('role_or_permission', \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class);

        // Register Blade directive for currency formatting
        Blade::directive('currency', function ($expression) {
            return "<?php echo App\Helpers\CurrencyHelper::formatDefault($expression); ?>";
        });
    }
}
