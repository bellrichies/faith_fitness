<?php

declare(strict_types=1);

namespace FaithFitness\Support;

use Closure;

final class Router
{
    /** @var array<int, array{method: string, path: string, pattern: string, handler: callable|array|string, middleware: array<int, class-string>}> */
    private array $routes = [];

    /** @var array<int, class-string> */
    private array $globalMiddleware = [];

    public function __construct(
        private readonly Container $container,
        private readonly Logger $logger
    ) {
    }

    public function middleware(string|array $middleware): void
    {
        foreach ((array) $middleware as $entry) {
            $this->globalMiddleware[] = $entry;
        }
    }

    /**
     * @param callable|array|string $handler
     * @param array<int, class-string> $middleware
     */
    public function get(string $path, callable|array|string $handler, array $middleware = []): void
    {
        $this->add('GET', $path, $handler, $middleware);
    }

    /**
     * @param callable|array|string $handler
     * @param array<int, class-string> $middleware
     */
    public function post(string $path, callable|array|string $handler, array $middleware = []): void
    {
        $this->add('POST', $path, $handler, $middleware);
    }

    /**
     * @param callable|array|string $handler
     * @param array<int, class-string> $middleware
     */
    public function add(string $method, string $path, callable|array|string $handler, array $middleware = []): void
    {
        $path = '/' . trim($path, '/');

        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'pattern' => $this->compilePattern($path),
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    public function dispatch(Request $request): Response
    {
        foreach ($this->routes as $route) {
            if ($route['method'] !== $request->method()) {
                continue;
            }

            if (! preg_match($route['pattern'], $request->path(), $matches)) {
                continue;
            }

            $params = array_filter(
                $matches,
                static fn (string|int $key): bool => is_string($key),
                ARRAY_FILTER_USE_KEY
            );

            return $this->runMiddleware(
                array_merge($this->globalMiddleware, $route['middleware']),
                $request,
                fn (Request $request): Response => $this->runHandler($route['handler'], $request, $params)
            );
        }

        $this->logger->info('Route not found.', [
            'method' => $request->method(),
            'path' => $request->path(),
        ]);

        return Response::html('Not Found', 404);
    }

    /**
     * @param array<int, class-string> $middleware
     * @param callable(Request): Response $destination
     */
    private function runMiddleware(array $middleware, Request $request, callable $destination): Response
    {
        $pipeline = array_reduce(
            array_reverse($middleware),
            fn (callable $next, string $middlewareClass): callable => function (Request $request) use ($next, $middlewareClass): Response {
                $middleware = $this->container->get($middlewareClass);

                if (! $middleware instanceof \FaithFitness\Middleware\MiddlewareInterface) {
                    throw new \RuntimeException(sprintf('[%s] is not valid middleware.', $middlewareClass));
                }

                return $middleware->handle($request, $next);
            },
            $destination
        );

        return $pipeline($request);
    }

    /**
     * @param callable|array|string $handler
     * @param array<string, string> $params
     */
    private function runHandler(callable|array|string $handler, Request $request, array $params): Response
    {
        if (is_array($handler) && is_string($handler[0])) {
            $controller = $this->container->get($handler[0]);

            return $controller->{$handler[1]}($request, ...array_values($params));
        }

        if (is_string($handler) && str_contains($handler, '@')) {
            [$class, $method] = explode('@', $handler, 2);
            $controller = $this->container->get($class);

            return $controller->{$method}($request, ...array_values($params));
        }

        if ($handler instanceof Closure || is_callable($handler)) {
            return $handler($request, ...array_values($params));
        }

        throw new \RuntimeException('Invalid route handler.');
    }

    private function compilePattern(string $path): string
    {
        $pattern = preg_replace('#\{([A-Za-z_][A-Za-z0-9_]*)\}#', '(?P<$1>[^/]+)', $path);

        return '#^' . ($pattern ?: '/') . '$#';
    }
}
