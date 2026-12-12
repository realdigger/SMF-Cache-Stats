<?php
/**
 * SMF Cache Stats: collect available backend statistics.
 * @package SMF Cache Stats
 * @copyright Copyright (c) 2017-2026, digger
 * @link https://github.com/realdigger/SMF-Cache-Stats
 * @license The MIT License (MIT) https://opensource.org/licenses/MIT
 * @version 1.0.3
 */

if (!defined('SMF')) {
    die('Hacking attempt...');
}

class CacheStats
{
    public
        $cache,
        $name,
        $rawStats,
        $stats,

        $version,
        $maxbytes,
        $bytes,
        $hits,
        $miss,
        $connections,
        $items,
        $scripts,
        $errors;
    /*
    $info['php_max'] = 0;
    $info['php_cur'] = 0;
    $info['var_max'] = 0;
    $info['var_cur'] = 0;
    $info['php_hits'] = 0;
    $info['var_hits'] = 0;
    $info['php_miss'] = 0;
    $info['var_miss'] = 0;
    $info['php_cached'] = 0;
    $info['var_cached'] = 0;
    $info['php_errors'] = 0;
    $info['var_errors'] = 0
     */

    /**
     * CacheStats constructor
     * @param string $cache
     * @return bool
     */
    public function __construct($cache = '')
    {
        $this->stats = array();
        if ($cache == 'opcache') {
            $this->cache = 'opcache';
        } else {
            $this->detectCache();
        }
    }


    /**
     * Detect supported optimizer
     * return void
     */
    private function detectCache()
    {
        global $cacheAPI, $modSettings;

        if (defined('SMF_VERSION') && version_compare(SMF_VERSION, '2.1', '>=')) {
            $supported = array('Apcu', 'MemcacheImplementation', 'MemcachedImplementation');
            $active = is_object($cacheAPI) ? get_class($cacheAPI) : '';
            $prefix = 'SMF\\Cache\\APIs\\';
            if (strpos($active, $prefix) === 0) {
                $active = substr($active, strlen($prefix));
            }
            $this->cache = in_array($active, $supported, true) ? $active : false;
        } elseif (function_exists('memcache_set') && !empty($modSettings['cache_memcached']) && trim($modSettings['cache_memcached']) != '') {
            $this->cache = 'memcached';
        } elseif (function_exists('eaccelerator_put')) {
            $this->cache = 'eaccelerator';
        } elseif (function_exists('mmcache_put')) {
            $this->cache = 'mmcache';
        } elseif (function_exists('apc_store')) {
            $this->cache = 'apc';
        } elseif (function_exists('output_cache_put')) {
            $this->cache = 'zend';
        } elseif (function_exists('xcache_set')) {
            $this->cache = 'xcache';
        } else {
            $this->cache = false;
        }
    }

    /**
     * Get stats
     * @return bool
     */
    public function getStats()
    {
        $this->stats = array();
        $this->rawStats = array();
        switch ($this->cache) {
            case 'opcache':
                return $this->getOpcacheStats();
                break;
            case 'memcached':
                return $this->getMemcacheStats();
                break;
            case 'MemcacheImplementation':
                return $this->getMemcacheStats();
                break;
            case 'MemcachedImplementation':
                return $this->getMemcachedStats();
                break;
            case 'apc':
                return $this->getApcStats();
                break;
            case 'apcu':
            case 'Apcu':
                return $this->getApcuStats();
                break;
        }
        return false;
    }


    /**
     * Get stats for Memcache
     * http://php.net/manual/en/memcache.getextendedstats.php
     */
    private function getMemcacheStats()
    {
        global $cache_memcached, $modSettings;

        if (!class_exists('Memcache')) {
            return false;
        }

        $memcache = new Memcache();
        $servers  = $this->getMemcacheServersList(
            !empty($cache_memcached) ? $cache_memcached : (!empty($modSettings['cache_memcached']) ? $modSettings['cache_memcached'] : 'localhost')
        );

        foreach ($servers as $server) {
            @$memcache->addServer($server[0], $server[1], false, 1, 1);
        }

        $this->rawStats = @$memcache->getExtendedStats();

        if (!is_array($this->rawStats)) {
            return false;
        }

        $memcache->close();
        return $this->prepareMemcacheStats();
    }

    private function getMemcachedStats()
    {
        global $cache_memcached;

        if (!class_exists('Memcached') || empty($cache_memcached)) {
            return false;
        }

        $memcached = new Memcached();
        $memcached->setOption(Memcached::OPT_CONNECT_TIMEOUT, 1000);
        $memcached->setOption(Memcached::OPT_POLL_TIMEOUT, 1000);
        foreach ($this->getMemcacheServersList($cache_memcached) as $server) {
            @$memcached->addServer($server[0], $server[1]);
        }

        $this->rawStats = @$memcached->getStats();
        return $this->prepareMemcacheStats();
    }

    private function prepareMemcacheStats()
    {
        if (!is_array($this->rawStats)) {
            return false;
        }

        foreach ($this->rawStats as $server => $stats) {
            if (!is_array($stats) || empty($stats['version'])) {
                continue;
            }

            $suffix = count($this->rawStats) > 1 ? ' (' . $server . ')' : '';
            foreach (array(
                'cache_stats_server_version' => 'version',
                'cache_stats_connections' => 'curr_connections',
                'cache_stats_items' => 'curr_items',
                'cache_stats_hits' => 'get_hits',
                'cache_stats_miss' => 'get_misses'
            ) as $key => $field) {
                if (isset($stats[$field]) && is_scalar($stats[$field])) {
                    $this->stats[$key] = (isset($this->stats[$key]) ? $this->stats[$key] . "\n" : '') . $stats[$field] . $suffix;
                }
            }
            foreach (array('cache_stats_maxbytes' => 'limit_maxbytes', 'cache_stats_bytes' => 'bytes') as $key => $field) {
                if (isset($stats[$field]) && is_numeric($stats[$field])) {
                    $this->stats[$key] = (isset($this->stats[$key]) ? $this->stats[$key] . "\n" : '') . round($stats[$field] / 1048576, 2) . $suffix;
                }
            }
        }

        return !empty($this->stats);
    }

    /**
     * Get stats for Apc
     * https://php.net/manual/ru/function.apcu-cache-info.php
     */
    private function getApcStats()
    {
        if (!function_exists('apc_cache_info')) {
            return false;
        }

        $this->rawStats = @apc_cache_info('user', true);
        return $this->prepareApcStats();
    }

    /**
     * Get stats for Apcu
     * https://php.net/manual/ru/function.apcu-cache-info.php
     */
    private function getApcuStats()
    {
        if (!function_exists('apcu_cache_info')) {
            return false;
        }

        $this->rawStats = @apcu_cache_info(true);
        return $this->prepareApcStats();
    }

    private function prepareApcStats()
    {
        if (!is_array($this->rawStats)) {
            return false;
        }

        foreach (array('cache_stats_num_slots' => 'num_slots', 'cache_stats_ttl' => 'ttl', 'cache_stats_hits' => 'num_hits', 'cache_stats_miss' => 'num_misses') as $key => $field) {
            if (isset($this->rawStats[$field]) && is_numeric($this->rawStats[$field])) {
                $this->stats[$key] = $this->rawStats[$field];
            }
        }
        if (!empty($this->rawStats['start_time']) && is_numeric($this->rawStats['start_time'])) {
            $this->stats['cache_stats_start_time'] = timeformat($this->rawStats['start_time']);
        }
        return !empty($this->stats);
    }

    /**
     * Get stats for Opcache
     * http://php.net/manual/en/function.opcache-get-status.php
     */
    private function getOpcacheStats()
    {
        if (!function_exists('opcache_get_status') || !function_exists('opcache_get_configuration')) {
            return false;
        }

        $config         = @opcache_get_configuration();
        $this->rawStats = @opcache_get_status(false);

        if (!is_array($config) || !is_array($this->rawStats) || empty($this->rawStats['opcache_enabled'])) {
            return false;
        }

        if (isset($config['version']['version']) && is_scalar($config['version']['version'])) {
            $this->stats['cache_stats_version'] = $config['version']['version'];
        }
        if (isset($config['directives']['opcache.memory_consumption']) && is_numeric($config['directives']['opcache.memory_consumption'])) {
            $this->stats['cache_stats_maxbytes'] = round($config['directives']['opcache.memory_consumption'] / 1048576, 2);
        }
        if (isset($this->rawStats['memory_usage']['used_memory']) && is_numeric($this->rawStats['memory_usage']['used_memory'])) {
            $this->stats['cache_stats_bytes'] = round($this->rawStats['memory_usage']['used_memory'] / 1048576, 2);
        }
        foreach (array('cache_stats_scripts' => 'num_cached_scripts', 'cache_stats_hits' => 'hits', 'cache_stats_miss' => 'misses') as $key => $field) {
            if (isset($this->rawStats['opcache_statistics'][$field]) && is_numeric($this->rawStats['opcache_statistics'][$field])) {
                $this->stats[$key] = $this->rawStats['opcache_statistics'][$field];
            }
        }
        return !empty($this->stats);
    }

    /**
     * Get stats for eAccelerator
     */
    private function getEacceleratorStats()
    {
        if (function_exists('eaccelerator_info')) {
            $this->rawStats = eaccelerator_info();
        }
    }

    /**
     * Get stats for XCache
     */
    private function getXCacheStats()
    {
        if (function_exists('xcache_info') && !ini_get('xcache.admin.enable_auth')) {
            $this->rawStats = xcache_info(XC_TYPE_VAR, 0);
        }
    }

    private function getZendCacheStats()
    {
    }

    /**
     * Get list of memcache(d) servers from settings list
     * @param string $list string with servers list
     * @return array array of servers
     */
    private function getMemcacheServersList($list = '')
    {
        if (trim($list) == '') {
            return array(array('localhost', 11211));
        } else {
            $servers = array();
            foreach (array_map('trim', explode(',', $list)) as $server) {
                if (defined('SMF_VERSION') && version_compare(SMF_VERSION, '2.1', '>=') && strpos($server, '/') !== false) {
                    $servers[] = array($server, 0);
                } elseif (preg_match('~^([^:\s]+)(?::([0-9]+))?$~D', $server, $match) && (!isset($match[2]) || ((int) $match[2] > 0 && (int) $match[2] <= 65535))) {
                    $servers[] = array($match[1], isset($match[2]) ? (int) $match[2] : 11211);
                }
            }
            return $servers;
        }
    }

}
