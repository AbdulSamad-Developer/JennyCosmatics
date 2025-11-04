

protected $routeMiddleware = [
    'auth' => \App\Http\Middleware\Authenticate::class,  // ← FIX: Add backslash
   
];