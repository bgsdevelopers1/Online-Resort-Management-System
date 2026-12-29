<?php
/**
 * Environment variable loader supporting local .env files without
 * overwriting existing server/container environment variables (e.g. Render).
 * Supports both CLOUDFLARE_* and CF_* variable naming conventions.
 */

if (!function_exists('orms_load_env')) {
    function orms_load_env($envPath = null)
    {
        static $loaded = false;
        if ($loaded) {
            return;
        }
        $loaded = true;

        if ($envPath === null) {
            $envPath = dirname(__DIR__) . '/.env';
        }
        if (!is_file($envPath) || !is_readable($envPath)) {
            return;
        }

        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || $trimmed[0] === '#') {
                continue;
            }
            if (strpos($trimmed, '=') === false) {
                continue;
            }
            list($name, $value) = explode('=', $trimmed, 2);
            $name = trim($name);
            $value = trim($value);

            // Strip optional export prefix
            if (strpos($name, 'export ') === 0) {
                $name = trim(substr($name, 7));
            }
            if ($name === '' || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
                continue;
            }

            // Strip matching surrounding quotes
            $len = strlen($value);
            if ($len >= 2) {
                $first = $value[0];
                $last = $value[$len - 1];
                if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                    $value = substr($value, 1, -1);
                }
            }

            // Never overwrite existing environment variables
            if (getenv($name) !== false || array_key_exists($name, $_ENV) || array_key_exists($name, $_SERVER)) {
                continue;
            }

            putenv($name . '=' . $value);
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

if (!function_exists('orms_env')) {
    function orms_env($keys, $default = null)
    {
        orms_load_env();
        $list = is_array($keys) ? $keys : array($keys);
        foreach ($list as $key) {
            $val = getenv($key);
            if ($val !== false && $val !== '') {
                return $val;
            }
            if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
                return $_ENV[$key];
            }
            if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
                return $_SERVER[$key];
            }
        }
        return $default;
    }
}

if (!function_exists('orms_cf_config')) {
    function orms_cf_config()
    {
        return array(
            'account_id' => orms_env(array('CLOUDFLARE_ACCOUNT_ID', 'CF_ACCOUNT_ID'), ''),
            'api_token' => orms_env(array('CLOUDFLARE_API_TOKEN', 'CF_API_TOKEN', 'API_TOKEN'), ''),
            'database_id' => orms_env(array('CLOUDFLARE_D1_DATABASE_ID', 'CF_D1_DATABASE_ID', 'D1_DATABASE_ID'), ''),
        );
    }
}

orms_load_env();
