<?php
// Settings come from the environment (Coolify), never from this repository.
function app_env($name, $default = '') {
	$value = getenv($name);

	return ($value === false || $value === '') ? $default : $value;
}

// Coolify can list several addresses, separated by commas: the first one is used.
$site_url = rtrim(trim(explode(',', app_env('SITE_URL', app_env('SERVICE_URL_APP', 'http://localhost')))[0]), '/') . '/';

define('DIR_SYSTEM', '/app/public/system/');
define('DIR_IMAGE', '/app/public/image/');
define('DIR_STORAGE', '/app/storage/');
define('DIR_CONFIG', DIR_SYSTEM . 'config/');
define('DIR_CACHE', DIR_STORAGE . 'cache/');
define('DIR_DOWNLOAD', DIR_STORAGE . 'download/');
define('DIR_LOGS', DIR_STORAGE . 'logs/');
define('DIR_MODIFICATION', DIR_STORAGE . 'modification/');
define('DIR_SESSION', DIR_STORAGE . 'session/');
define('DIR_UPLOAD', DIR_STORAGE . 'upload/');

define('DB_DRIVER', 'mysqli');
define('DB_HOSTNAME', app_env('DB_HOSTNAME', 'db'));
define('DB_USERNAME', app_env('DB_USERNAME', 'ujjvalbharat'));
define('DB_PASSWORD', app_env('DB_PASSWORD'));
define('DB_DATABASE', app_env('DB_DATABASE', 'ujjvalbharat'));
define('DB_PORT', app_env('DB_PORT', '3306'));
define('DB_PREFIX', 'oc_');
