<?php

declare(strict_types=1);

use theedit\shared\configuration\AppConfiguration;
use theedit\shared\configuration\Application;
use theedit\shared\configuration\ComponentFactory;
use theedit\shared\configuration\PhpSessionStore;
use theedit\shared\presentation\Request;

// PHP's built-in server asks this script for every address; let it serve real files itself.
if (PHP_SAPI === 'cli-server') {
    $file = realpath(__DIR__ . rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)));
    if ($file !== false && is_file($file) && str_starts_with($file, __DIR__ . DIRECTORY_SEPARATOR . 'assets')) {
        return false;
    }
}

require dirname(__DIR__) . '/src/bootstrap.php';

ini_set('display_errors', '0');
error_reporting(E_ALL);

$isSecure = ($_SERVER['HTTPS'] ?? 'off') !== 'off';
header_remove('X-Powered-By');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: blob:; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

$configuration = AppConfiguration::load(dirname(__DIR__));
$request = Request::fromGlobals();
$components = new ComponentFactory($configuration, new PhpSessionStore($request->baseUrl, $isSecure));

(new Application($configuration, $components))->handle($request)->send();
