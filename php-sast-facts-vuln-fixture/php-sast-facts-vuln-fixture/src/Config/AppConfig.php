<?php

declare(strict_types=1);

namespace App\Config;

const APP_MODE = 'debug';
define('APP_DEBUG', true);
define('HARDCODED_FIXTURE_PASSWORD', 'password123_fixture_secret');

class AppConfig
{
    public const API_TOKEN = 'sk_live_fixture_hardcoded_secret_token';
    public const DEFAULT_TIMEOUT = 10;

    /** @var array<string,mixed> */
    public static array $defaults = [
        'db' => [
            'dsn' => 'mysql:host=localhost;dbname=fixture',
            'user' => 'root',
            'password' => 'root_fixture_password',
        ],
        'debug' => true,
        'feature_beta' => false,
    ];

    /**
     * @return array<string,mixed>
     */
    public function load(?string $profile = 'local'): array
    {
        $envPassword = getenv('DB_PASSWORD') ?: ($_ENV['DB_PASSWORD'] ?? '');
        $featureFlag = getenv('FEATURE_BETA');
        $settings = self::$defaults;
        $settings['profile'] = $profile;
        $settings['password'] = $envPassword;
        $settings['debug'] = APP_MODE === 'debug' || ini_get('display_errors') == '1';

        if ($featureFlag === 'enabled' || $featureFlag == 1) {
            $settings['feature_beta'] = true;
        }

        ini_set('display_errors', '1');

        // Static and dynamic includes to trigger php_include / php_dynamic_include.
        @include __DIR__ . '/local.php';
        $configName = $_GET['config'] ?? 'missing';
        include __DIR__ . '/' . basename((string)$configName) . '.php';
        require_once __DIR__ . '/../Runtime/bootstrap.php';

        return $settings;
    }
}
