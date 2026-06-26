<?php 
// File: bootstrap/app.php 
 
use Spatie\Permission\Exceptions\UnauthorizedException;
use Illuminate\Http\Request;
use Illuminate\Foundation\Application; 
use Illuminate\Foundation\Configuration\Exceptions; 
use Illuminate\Foundation\Configuration\Middleware; 
 
return Application::configure(basePath: dirname(__DIR__)) 
    ->withRouting( 
        web: __DIR__.'/../routes/web.php', 
        commands: __DIR__.'/../routes/console.php', 
        health: '/up', 
    ) 
    ->withMiddleware(function (Middleware $middleware) { 
        // Daftarkan alias middleware Spatie 
        $middleware->alias([ 
            'role'       => \Spatie\Permission\Middleware\RoleMiddleware::class, 
            'permission' => 
\Spatie\Permission\Middleware\PermissionMiddleware::class, 
            'role_or_permission' => 
\Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class, 
        ]); 
    }) 
    ->withExceptions(function (Exceptions $exceptions) { 
        $exceptions->render(function (\Spatie\Permission\Exceptions\UnauthorizedException $exception, Request $request) { 
           abort(403);
        }); 
    })->create();