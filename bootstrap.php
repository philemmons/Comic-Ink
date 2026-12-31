<?php

declare(strict_types=1);

use Dotenv\Dotenv;

try {
    // Load Composer dependencies.
    require_once __DIR__ . '/vendor/autoload.php';

    // Locate the private configuration directory.
    $envPath = dirname(__DIR__)
        . '/private_config/ci';

    // Verify that the environment file exists
    // and is readable.
    if (!is_readable($envPath . '/.env')) {
        throw new RuntimeException(
            'Environment configuration unavailable.'
        );
    }

    // Load environment variables.
    $dotenv = Dotenv::createImmutable($envPath);
    $dotenv->load();

    // Validate required variables.
    $dotenv->required([
        'APP_ENV',
        'APP_DEBUG',
        'DB_HOST',
        'DB_PORT',
        'DB_NAME',
        'DB_USER',
        'DB_PASSWORD'
    ])->notEmpty();

    // Validate variable types and values.
    $dotenv->required('APP_ENV')
        ->allowedValues([
            'development',
            'staging',
            'production'
        ]);

    $dotenv->required('APP_DEBUG')->isBoolean();
    $dotenv->required('DB_PORT')->isInteger();

} catch (Throwable $e) {

    // Do not log or display secret values.
    error_log('Application configuration failed.');

    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "Configuration unavailable.\n");
        exit(1);
    }

    http_response_code(500);
    exit('Application temporarily unavailable.');
}