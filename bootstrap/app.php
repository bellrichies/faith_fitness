<?php

declare(strict_types=1);

use Dotenv\Dotenv;
use FaithFitness\Middleware\SecurityHeadersMiddleware;
use FaithFitness\Support\Config;
use FaithFitness\Support\Container;
use FaithFitness\Support\Database;
use FaithFitness\Support\ErrorHandler;
use FaithFitness\Support\Logger;
use FaithFitness\Support\Router;
use FaithFitness\Support\Session;
use FaithFitness\Support\View;

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';

if (is_file(BASE_PATH . DIRECTORY_SEPARATOR . '.env')) {
    Dotenv::createImmutable(BASE_PATH)->safeLoad();
}

$config = new Config(BASE_PATH);
$config->load();

date_default_timezone_set((string) $config->get('app.timezone', 'Africa/Lagos'));

$logger = new Logger(storage_path('logs'), (string) $config->get('app.logging.level', 'debug'));
(new ErrorHandler($config, $logger))->register();

$container = new Container();
$container->instance(Config::class, $config);
$container->instance(Logger::class, $logger);
$container->singleton(View::class, fn (Container $container): View => new View(BASE_PATH . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views'));
$container->singleton(Session::class, fn (Container $container): Session => new Session($container->get(Config::class)));
$container->singleton(Database::class, function (Container $container): Database {
    /** @var Config $config */
    $config = $container->get(Config::class);
    $defaultConnection = (string) $config->get('database.default', 'mysql');
    $databaseConfig = $config->get('database.connections.' . $defaultConnection, []);

    /** @var Logger $logger */
    $logger = $container->get(Logger::class);

    return new Database(is_array($databaseConfig) ? $databaseConfig : [], $logger);
});

/** @var Session $session */
$session = $container->get(Session::class);
$session->start();

$router = new Router($container, $logger);
$router->middleware(SecurityHeadersMiddleware::class);

(require BASE_PATH . DIRECTORY_SEPARATOR . 'routes' . DIRECTORY_SEPARATOR . 'web.php')($router);
(require BASE_PATH . DIRECTORY_SEPARATOR . 'routes' . DIRECTORY_SEPARATOR . 'api.php')($router);

return [
    'config' => $config,
    'container' => $container,
    'router' => $router,
];
