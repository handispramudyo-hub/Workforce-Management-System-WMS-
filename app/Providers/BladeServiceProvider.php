<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class BladeServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->afterResolving('blade.compiler', function ($blade) {
            $blade->directive('role', function ($expression) {
                return "<?php if(auth()->check() && in_array(auth()->user()->role, [{$expression}])): ?>";
            });

            $blade->directive('endrole', function () {
                return '<?php endif; ?>';
            });
        });
    }
}
