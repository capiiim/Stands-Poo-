<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use App\Exceptions\PagoInvalidoException;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', api: __DIR__.'/../routes/api.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware): void {})
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(fn(Request $request, Throwable $e) => $request->is('api/*') || $request->expectsJson());
        $exceptions->render(function(PagoInvalidoException $e, Request $request) {
            if ($request->is('api/*')) return response()->json(['error'=>$e->getMessage()],422);
        });
        $exceptions->render(function(QueryException $e, Request $request) {
            if ($request->is('api/*') && (str_starts_with((string)$e->getCode(),'23') || str_contains($e->getMessage(),'database is locked')))
                return response()->json(['error'=>'Conflicto de integridad o base ocupada; revise los datos e intente de nuevo.'],409);
        });
    })->create();
