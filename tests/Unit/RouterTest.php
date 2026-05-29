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

    public function testItReturnsNotFoundForUnknownRoutes(): void
    {
        $router = new Router(new Container(), new Logger(sys_get_temp_dir()));

        $response = $router->dispatch(new Request('GET', '/missing', [], [], [], []));

        self::assertSame(404, $response->status());
    }
}
