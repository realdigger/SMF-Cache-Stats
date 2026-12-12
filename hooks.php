<?php
/**
 * SMF Cache Stats: register and remove package integration hooks.
 * @package SMF Cache Stats
 * @copyright Copyright (c) 2017-2026, digger
 * @link https://github.com/realdigger/SMF-Cache-Stats
 * @license The MIT License (MIT) https://opensource.org/licenses/MIT
 * @version 1.0.3
 */

global $context, $user_info;

$hooks = array(
    'integrate_pre_include' => '$sourcedir/Mod-CacheStats.php',
    'integrate_pre_load'    => 'loadCacheStatsHooks'
);

if (file_exists(dirname(__FILE__) . '/SSI.php') && !defined('SMF')) {
    require_once(dirname(__FILE__) . '/SSI.php');
} elseif (!defined('SMF')) {
    die('<b>Error:</b> Cannot install - please verify that you put this file in the same place as SMF\'s index.php and SSI.php files.');
}

if ((SMF == 'SSI') && !$user_info['is_admin']) {
    die('Admin privileges required.');
}
if (SMF == 'SSI') {
    checkSession('request');
}

if (!empty($context['uninstalling'])) {
    $call = 'remove_integration_function';
} else {
    $call = 'add_integration_function';
}

foreach ($hooks as $hook => $function) {
    $call($hook, $function);
}

if (SMF == 'SSI') {
    global $scripturl;
    echo 'Database changes are complete! <a href="' . htmlspecialchars($scripturl, ENT_QUOTES, $context['character_set']) . '">Return to the main page</a>.';
}
