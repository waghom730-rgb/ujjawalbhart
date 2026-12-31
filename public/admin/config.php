<?php
require_once('/app/docker/config-common.php');

define('HTTP_SERVER', $site_url . 'admin/');
define('HTTPS_SERVER', $site_url . 'admin/');
define('HTTP_CATALOG', $site_url);
define('HTTPS_CATALOG', $site_url);

define('DIR_APPLICATION', '/app/public/admin/');
define('DIR_CATALOG', '/app/public/catalog/');
define('DIR_LANGUAGE', DIR_APPLICATION . 'language/');
define('DIR_TEMPLATE', DIR_APPLICATION . 'view/template/');
