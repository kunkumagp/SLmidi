<?php
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
return Application::configure(basePath: dirname(__DIR__))
 ->withRouting(web: __DIR__.'/../routes/web.php',api: __DIR__.'/../routes/api.php',commands: __DIR__.'/../routes/console.php',health: '/up')
 ->withMiddleware(function (Middleware $middleware): void {
  $middleware->append(SecurityHeaders::class);
  $middleware->alias(['admin'=>EnsureAdmin::class]);
  $middleware->redirectGuestsTo(fn (Request $request)=>route('admin.login'));
 })
 ->withExceptions(function (Exceptions $exceptions): void {
  $exceptions->render(function (ValidationException $exception, Request $request) {
   if ($request->is('api/*')) {
    return response()->json(['success' => false, 'message' => 'The supplied data is invalid.', 'errors' => $exception->errors()], 422);
   }
  });
  $exceptions->render(function (NotFoundHttpException $exception, Request $request) {
   if ($request->is('api/*')) {
    return response()->json(['success' => false, 'message' => 'Resource not found.', 'errors' => []], 404);
   }
  });
  $exceptions->render(function (MethodNotAllowedHttpException $exception, Request $request) {
   if ($request->is('api/*')) {
    return response()->json(['success' => false, 'message' => 'HTTP method not allowed.', 'errors' => []], 405);
   }
  });
  $exceptions->render(function (ThrottleRequestsException $exception, Request $request) {
   if ($request->is('api/*')) {
    return response()->json(['success' => false, 'message' => 'Too many requests.', 'errors' => []], 429, $exception->getHeaders());
   }
  });
 })->create();
