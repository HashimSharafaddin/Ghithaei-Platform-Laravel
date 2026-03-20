<?php

declare(strict_types=1);

/**
 * PHPUnit / Pest bootstrap.
 *
 * Some Composer builds (especially with --optimize-autoloader on certain PHP/Composer
 * combinations) omit `PHPUnit\Runner\CodeCoverageInitializationStatus` from the merged
 * classmap even though the file ships with phpunit/phpunit. That triggers:
 * "Class PHPUnit\Runner\CodeCoverageInitializationStatus not found" when code coverage
 * bootstrap runs.
 */
$autoload = dirname(__DIR__).'/vendor/autoload.php';

if (! is_file($autoload)) {
    throw new RuntimeException('Install dependencies first: composer install');
}

require $autoload;

$phpunitEnum = dirname(__DIR__).'/vendor/phpunit/phpunit/src/Runner/CodeCoverageInitializationStatus.php';

if (is_file($phpunitEnum) && ! enum_exists(\PHPUnit\Runner\CodeCoverageInitializationStatus::class, false)) {
    require_once $phpunitEnum;
}
