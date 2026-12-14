<?php

use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

/*
| Every route is served under /api/v1 and named api.v1.*.
| Each module registers its own routes in app/Modules/<Module>/routes.php.
*/

Route::name('api.v1.')->group(function (): void {
    Route::get('health', HealthController::class)->name('health');

    foreach (glob(app_path('Modules/*/routes.php')) ?: [] as $moduleRoutes) {
        require $moduleRoutes;
    }
});
