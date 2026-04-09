<?php
/**
 * Sistema de Cache Simples para o Calendário
 * Melhora performance reduzindo queries desnecessárias
 */

class CalendarCache {
    private static $cache_dir = __DIR__ . '/../../cache/';
    private static $cache_time = 300; // 5 minutos

    public static function init() {
        if (!is_dir(self::$cache_dir)) {
            mkdir(self::$cache_dir, 0755, true);
        }
    }

    public static function get($key) {
        $file = self::$cache_dir . md5($key) . '.cache';
        if (file_exists($file) && (time() - filemtime($file)) < self::$cache_time) {
            return unserialize(file_get_contents($file));
        }
        return false;
    }

    public static function set($key, $data) {
        $file = self::$cache_dir . md5($key) . '.cache';
        file_put_contents($file, serialize($data));
    }

    public static function clear() {
        $files = glob(self::$cache_dir . '*.cache');
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }

    public static function cleanup() {
        $files = glob(self::$cache_dir . '*.cache');
        foreach ($files as $file) {
            if ((time() - filemtime($file)) > self::$cache_time) {
                unlink($file);
            }
        }
    }
}

// Inicializar cache
CalendarCache::init();
?>