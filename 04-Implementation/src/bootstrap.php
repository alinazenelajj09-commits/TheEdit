<?php

declare(strict_types=1);

/**
 * Class loading. Composer's autoloader is used when "composer install" was run;
 * otherwise this small PSR-4 loader does the same job, so the application also
 * starts on a computer without Composer.
 */
$composer = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($composer)) {
    require $composer;
} else {
    spl_autoload_register(static function (string $class): void {
        if (str_starts_with($class, 'theedit\\')) {
            $file = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';
            if (is_file($file)) {
                require $file;
            }
        }
    });
}

mb_internal_encoding('UTF-8');
date_default_timezone_set('Europe/Belgrade');
