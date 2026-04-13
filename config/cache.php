<?php
/**
 * Sistema de Cache Simples para o Calendário
 * Melhora performance reduzindo queries desnecessárias
 */

if (!function_exists('env')) {
    function env(string $key, ?string $default = null): ?string {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($value === false || $value === null || $value === '') {
            return $default;
        }
        return (string) $value;
    }
}

class CalendarCache {
    private static $cache_dir = __DIR__ . '/../../cache/';
    private static $cache_time = 300; // 5 minutos
    private static $redis = null;

    private static function driver(): string {
        return strtolower((string) (env('CACHE_DRIVER', 'file') ?? 'file'));
    }

    private static function redis() {
        if (self::$redis !== null) {
            return self::$redis;
        }

        if (self::driver() !== 'redis' || !class_exists('Redis')) {
            return null;
        }

        $redisClass = 'Redis';
        $redis = new $redisClass();
        $ok = @$redis->connect((string) env('REDIS_HOST', '127.0.0.1'), (int) env('REDIS_PORT', '6379'));
        if (!$ok) {
            return null;
        }

        $redisDb = (int) (env('REDIS_DB', '0') ?? '0');
        if ($redisDb > 0) {
            $redis->select($redisDb);
        }

        self::$redis = $redis;
        return self::$redis;
    }

    public static function init() {
        if (self::driver() !== 'redis' && !is_dir(self::$cache_dir)) {
            mkdir(self::$cache_dir, 0755, true);
        }
    }

    public static function get($key) {
        $redis = self::redis();
        if ($redis) {
            $raw = $redis->get('calendar:' . md5((string) $key));
            return $raw !== false ? unserialize($raw) : false;
        }

        $file = self::$cache_dir . md5($key) . '.cache';
        if (file_exists($file) && (time() - filemtime($file)) < self::$cache_time) {
            return unserialize(file_get_contents($file));
        }
        return false;
    }

    public static function set($key, $data) {
        $redis = self::redis();
        if ($redis) {
            $redis->setex('calendar:' . md5((string) $key), self::$cache_time, serialize($data));
            return;
        }

        $file = self::$cache_dir . md5($key) . '.cache';
        file_put_contents($file, serialize($data));
    }

    public static function clear() {
        $redis = self::redis();
        if ($redis) {
            $keys = $redis->keys('calendar:*');
            if (!empty($keys)) {
                $redis->del($keys);
            }
            return;
        }

        $files = glob(self::$cache_dir . '*.cache');
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }

    public static function cleanup() {
        if (self::redis()) {
            return; // Expiração automática no Redis via TTL.
        }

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