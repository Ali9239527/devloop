<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Helper\ErrorHelper;
use Illuminate\Support\Facades\Blade;

class ErrorHelperServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Blade::directive('displayErrors', function () {
            return "<?php echo App\Helper\ErrorHelper::displayErrors(\$errors); ?>";
});
}
}