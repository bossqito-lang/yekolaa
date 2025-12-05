<?php

// Check PHP version.
$minPhpVersion = '7.4'; // ci4 requires PHP 7.4 or newer
if (version_compare(PHP_VERSION, $minPhpVersion, '<')) {
    $message = sprintf(
        'Your PHP version must be %s or higher to run CodeIgniter. Current version: %s',
        $minPhpVersion,
        PHP_VERSION
    );

    exit($message);
}

// Path to the front controller (this file)
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);

// Define BASEPATH for security
define('BASEPATH', realpath(FCPATH . '../app/') . DIRECTORY_SEPARATOR);

// Define APP_NAMESPACE
define('APP_NAMESPACE', 'App');

// Define COMPOSER_PATH
define('COMPOSER_PATH', realpath(FCPATH . '../vendor/'));

// Define ENVIRONMENT
define('ENVIRONMENT', 'development');

// Define exit constants
define('EXIT_ERROR', 1);

/*
 *---------------------------------------------------------------
 * BOOTSTRAP THE APPLICATION
 *---------------------------------------------------------------
 * This process sets up the path constants, loads and registers
 * our autoloader, and loads our dependencies.
 */

// Load our paths config file
// This is the line that might need to be changed, depending on your folder structure.
require realpath(FCPATH . '../app/Config/Paths.php');
// ^^^ Change this line if you move your application folder

$paths = new Config\Paths();

// Ensure the current directory is pointing to the front controller's directory
chdir(FCPATH);

$bootstrap = rtrim($paths->systemDirectory, '\\/ ') . DIRECTORY_SEPARATOR . 'bootstrap.php';
$app       = require realpath($bootstrap);

/*
 *---------------------------------------------------------------
 * LAUNCH THE APPLICATION
 *---------------------------------------------------------------
 * Now that everything is set up, it's time to actually fire
 * up the engines and make this app do its thang.
 */

$app = Config\Services::codeigniter();
$app->initialize();
$context = is_cli() ? 'php-cli' : 'web';
$app->setContext($context);

/*
 *---------------------------------------------------------------
 * LAUNCH THE APPLICATION
 *---------------------------------------------------------------
 * Now that everything is set up, it's time to actually fire
 * up the engines and make this app do its thang.
 */

$app->run();

// Save the current memory usage
$memoryUsage = round(memory_get_usage(true) / 1024 / 1024, 2);

// Clean up
unset($app); 