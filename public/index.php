<?php
/**
 * Front Controller - Single Entry Point
 * All HTTP requests are routed through this file
 */

// Define base paths
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('VIEW_PATH', BASE_PATH . '/views');
define('CONFIG_PATH', BASE_PATH . '/config');
define('PUBLIC_PATH', __DIR__);

// Require Composer autoloader
require_once BASE_PATH . '/vendor/autoload.php';

// Load configuration
$config = require CONFIG_PATH . '/app.php';

// Initialize and run application
use App\Core\App;

$app = new App($config);
$app->run();
