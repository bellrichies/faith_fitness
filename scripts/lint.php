<?php

declare(strict_types=1);

$paths = [
    'app',
    'bootstrap',
    'config',
    'database',
    'public',
    'routes',
    'tests',
];

$failed = false;

foreach ($paths as $path) {
    if (! is_dir($path)) {
        continue;
    }

    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path));

    foreach ($files as $file) {
        if (! $file->isFile() || $file->getExtension() !== 'php') {
            continue;
        }

        $output = [];
        $command = sprintf('php -l %s', escapeshellarg($file->getPathname()));
        exec($command, $output, $exitCode);

        foreach ($output as $line) {
            echo $line . PHP_EOL;
        }

        if ($exitCode !== 0) {
            $failed = true;
        }
    }
}

exit($failed ? 1 : 0);
