<?php
/**
 * SMF Cache Stats: cache statistics on the server settings page.
 * @package SMF Cache Stats
 * @copyright Copyright (c) 2017-2026, digger
 * @link https://github.com/realdigger/SMF-Cache-Stats
 * @license The MIT License (MIT) https://opensource.org/licenses/MIT
 * @version 1.0.3
 */

if (!defined('SMF')) {
    die('Hacking attempt...');
}


/**
 * Load all needed hooks
 */
function loadCacheStatsHooks()
{
    add_integration_function('integrate_menu_buttons', 'addCacheStatsCopyright', false);
    add_integration_function('integrate_load_theme', 'loadCacheStatsLanguage', false);
    if (defined('SMF_VERSION') && version_compare(SMF_VERSION, '2.1', '>=')) {
        add_integration_function('integrate_modify_cache_settings', 'viewCacheStats', false);
    } else {
        add_integration_function('integrate_admin_areas', 'viewCacheStats', false);
    }
}

function loadCacheStatsLanguage()
{
    if (!empty($_REQUEST['action']) && $_REQUEST['action'] == 'admin' && !empty($_REQUEST['area']) && $_REQUEST['area'] == 'serversettings' && !empty($_REQUEST['sa']) && $_REQUEST['sa'] == 'cache' && allowedTo('admin_forum')) {
        loadLanguage('CacheStats/CacheStats');
    }
}

function prepareCacheStatsInfo($stats = array(), $title = '')
{
    global $txt, $context;

    $titles = array('opcache' => 'OPcache', 'apc' => 'APC', 'apcu' => 'APCu', 'Apcu' => 'APCu');
    $title = isset($titles[$title]) ? $titles[$title] : ucwords($title);

    $text =
        '<div class="information cache_stats">' .
        '<dl class="settings">' .
        '<dt><strong>' . htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, $context['character_set']) . '</strong></dt><dd>&nbsp;</dd>';

    foreach ($stats as $key => $value) {
        $label = isset($txt[$key]) ? $txt[$key] : $key;
        $text .= '<dt>' . htmlspecialchars($label, ENT_QUOTES | ENT_SUBSTITUTE, $context['character_set']) . '</dt><dd>' . nl2br(htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, $context['character_set'])) . '</dd>';
    }

    $text .= '</dl></div>';

    return $text;
}

/**
 * Add mod admin area
 * @return bool
 */

function viewCacheStats()
{
    global $sourcedir, $context, $settings;

    if (empty($_REQUEST['action']) || $_REQUEST['action'] != 'admin' || empty($_REQUEST['area']) || $_REQUEST['area'] != 'serversettings' || empty($_REQUEST['sa']) || $_REQUEST['sa'] != 'cache' || isset($_GET['save']) || !allowedTo('admin_forum') || !empty($context['cache_stats_loaded'])) {
        return false;
    }
    $context['cache_stats_loaded'] = true;

    require_once($sourcedir . '/Class-CacheStats.php');
    loadLanguage('CacheStats/CacheStats');
    $context['html_headers'] .= '<link rel="stylesheet" href="' . htmlspecialchars($settings['default_theme_url'] . '/css/cache-stats.css?103', ENT_QUOTES, $context['character_set']) . '" />';

    // Check for opcache
    $opcacheStats = new CacheStats('opcache');
    $context['cacheStatsBuffer'] = $opcacheStats->getStats() ? prepareCacheStatsInfo($opcacheStats->stats, $opcacheStats->cache) : '';

    $cacheStats = new CacheStats();

    if ($cacheStats->getStats()) {
        $context['cacheStatsBuffer'] .= prepareCacheStatsInfo($cacheStats->stats, str_replace('Implementation', '', $cacheStats->cache));
    }

    if (!empty($context['cacheStatsBuffer'])) {
        $context['settings_insert_above'] = (isset($context['settings_insert_above']) ? $context['settings_insert_above'] : '') . $context['cacheStatsBuffer'];
    }

    unset($opcacheStats, $cacheStats);
    return true;
}

/**
 * Add mod copyright to the forum credit's page
 */
function addCacheStatsCopyright()
{
    global $context;

    if (!empty($context['current_action']) && $context['current_action'] == 'credits') {
        $context['copyrights']['mods'][] = '<a href="https://github.com/realdigger/SMF-Cache-Stats" target="_blank" rel="noopener">Cache Stats</a> &copy; 2017-2026, digger';
    }
}
