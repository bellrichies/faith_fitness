<?php

declare(strict_types=1);

namespace FaithFitness\Tests\Unit;

use FaithFitness\Support\Config;
use PHPUnit\Framework\TestCase;

final class ConfigTest extends TestCase
{
    public function testItLoadsConfigFilesAndReadsDotNotation(): void
    {
        $_ENV['APP_NAME'] = 'Faith & Fitness Rally Lagos';

        $config = new Config(BASE_PATH);
        $config->load();

        self::assertSame('Faith & Fitness Rally Lagos', $config->get('app.name'));
        self::assertSame('fallback', $config->get('app.missing.value', 'fallback'));
    }
}
