<?php

namespace App\Config;

class CConfig {
    private static ?CConfig $instance = null;
    private array $settings;

    private function __construct() {
        $this->settings = require __DIR__ . '/config.php';
    }

    public static function getInstance(): CConfig {
        if (self::$instance === null) {
            self::$instance = new CConfig();
        }
        return self::$instance;
    }

    public function get(string $path, $default = null) {
        $keys = explode('.', $path);
        $value = $this->settings;

        foreach ($keys as $key) {
            if (!isset($value[$key])) return $default;
            $value = $value[$key];
        }

        return $value;
    }
}
