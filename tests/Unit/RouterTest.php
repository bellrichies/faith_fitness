<?php

declare(strict_types=1);

namespace FaithFitness\Tests\Unit;

use FaithFitness\Support\Container;
use FaithFitness\Support\Logger;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Router;
use PHPUnit\Framework\TestCase;

final class RouterTest extends TestCase
{
    public function testItDispatchesGetRoutesWithParameters(): void
    {
        $router = new Router(new Container(), new Logger(sys_get_temp_dir()));
        $router->get('/payment/{registrationCode}', static function (Request $request, string $registrationCode): Response {
            return Response::json([
                'code' => $registrationCode,
            ]);
        });

        $response = $router->dispatch(new Request('GET', '/payment/FFRL-2026-8K2Q9Z', [], [], [], []));

        self::assertSame(200, $response->status());
        self::assertSame('{"code":"FFRL-2026-8K2Q9Z"}', $response->content());
    }

    /**
     * Regression: the static /payment/callback route must win over the dynamic
     * /payment/{registrationCode} route when registered first, so the Paystack
     * callback is never captured as a registration code (which redirected users
     * to the homepage instead of verifying the payment).
     */
    public function testStaticRouteTakesPrecedenceWhenRegisteredBeforeDynamicRoute(): void
    {
        $router = new Router(new Container(), new Logger(sys_get_temp_dir()));
        $router->get('/payment/callback', static fn (Request $request): Response => Response::json(['handler' => 'callback']));
        $router->get('/payment/{registrationCode}', static fn (Request $request, string $registrationCode): Response => Response::json(['handler' => 'show', 'code' => $registrationCode]));

        $callback = $router->dispatch(new Request('GET', '/payment/callback', [], [], [], []));
        self::assertSame('{"handler":"callback"}', $callback->content());

        $show = $router->dispatch(new Request('GET', '/payment/FFRL-2026-8K2Q9Z', [], [], [], []));
        self::assertSame('{"handler":"show","code":"FFRL-2026-8K2Q9Z"}', $show->content());
    }

    public function testItReturnsNotFoundForUnknownRoutes(): void
    {
        $router = new Router(new Container(), new Logger(sys_get_temp_dir()));

        $response = $router->dispatch(new Request('GET', '/missing', [], [], [], []));

        self::assertSame(404, $response->status());
    }
}
