<?php

declare(strict_types=1);

/** Command line version of the setup page: php database/install.php [--without-demo] */

use theedit\shared\configuration\AppConfiguration;
use theedit\shared\configuration\DatabaseInstaller;

if (PHP_SAPI !== 'cli') {
    exit;
}
require dirname(__DIR__) . '/src/bootstrap.php';

try {
    (new DatabaseInstaller(AppConfiguration::load(dirname(__DIR__))))->install(!in_array('--without-demo', $argv, true));
    echo "The database is ready.\n";
} catch (Throwable $exception) {
    fwrite(STDERR, $exception->getMessage() . "\n");
    exit(1);
}
