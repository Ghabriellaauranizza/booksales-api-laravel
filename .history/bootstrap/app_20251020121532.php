<?php

/*
|--------------------------------------------------------------------------
| Create The Application
|--------------------------------------------------------------------------
|
| The first thing we will do is create a new Laravel application instance
| which serves as the "glue" for all the components of Laravel, and is
| the IoC container for the system binding all of the various parts.
|
*/

$app = new Illuminate\Foundation\Application(
    $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
);

/*
|--------------------------------------------------------------------------
| Bind Important Interfaces
|--------------------------------------------------------------------------
|
| Next, we need to bind some important interfaces into the container so
| we will be able to resolve them when needed. The kernels serve the
| incoming requests to this application from both the web and CLI.
|
*/

$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    App\Http\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);

/*
|--------------------------------------------------------------------------
| Register Middleware Alias (Custom)
|--------------------------------------------------------------------------
|
| Di Laravel 9 sebenarnya ini dilakukan di Kernel.php, tapi jika kamu ingin
| tetap menambahkan di sini seperti di Laravel 11, kamu bisa mendaftarkan
| alias middleware secara manual menggunakan resolusi container.
|
*/

$app->booted(function () use ($app) {
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    $router = $app->make(Illuminate\Routing\Router::class);

    // Daftarkan alias middleware CheckRole
    $router->aliasMiddleware('role', \App\Http\Middleware\CheckRole::class);
});

/*
|--------------------------------------------------------------------------
| Return The Application
|--------------------------------------------------------------------------
|
| This script returns the application instance. The instance is given to
| the calling script so we can separate the building of the instances
| from the actual running of the application and sending responses.
|
*/

return $app;
