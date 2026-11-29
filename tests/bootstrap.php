<?php

namespace ICanBoogie;

use ICanBoogie\Autoconfig\Autoconfig;

chdir(__DIR__);

require __DIR__ . '/../vendor/autoload.php';

if (file_exists(__DIR__ . '/var/cache/container-compiled.php')) {
    unlink(__DIR__ . '/var/cache/container-compiled.php');
}

$autoconfig = Autoconfig::get();
// Listed last, although it weighs less than the application's paths.
$framework_path = [ __DIR__ . '/framework/config' => Autoconfig::CONFIG_WEIGHT_FRAMEWORK ];

$weights = $autoconfig->config_path_weights + $framework_path;

boot($autoconfig->with([ Autoconfig::ARG_CONFIG_PATH_WEIGHTS => $weights ]));

namespace Test\ICanBoogie\Binding\SymfonyDependencyInjection;

use DirectoryIterator;
use RegexIterator;

use function unlink;

const SANDBOX = __DIR__ . "/sandbox";

$di = new DirectoryIterator(SANDBOX);
$di = new RegexIterator($di, '/\.php$/');

foreach ($di as $file) {
    /** @var \DirectoryIterator $file */

    unlink($file->getPathname());
}
