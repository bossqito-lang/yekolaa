<?php

/**
 * --------------------------------------------------------------------------
 * DEVELOPMENT ENVIRONMENT
 * --------------------------------------------------------------------------
 *
 * This file contains the configuration for the development environment.
 */

// Define missing constants for CodeIgniter 4
if (!defined('EXIT_DATABASE')) {
    define('EXIT_DATABASE', 8);
}

if (!defined('EXIT_UNKNOWN_FILE')) {
    define('EXIT_UNKNOWN_FILE', 4);
}

if (!defined('EXIT_UNKNOWN_CLASS')) {
    define('EXIT_UNKNOWN_CLASS', 5);
}

if (!defined('EXIT_UNKNOWN_METHOD')) {
    define('EXIT_UNKNOWN_METHOD', 6);
}

if (!defined('EXIT_USER_INPUT')) {
    define('EXIT_USER_INPUT', 7);
}

if (!defined('EXIT_CONFIG')) {
    define('EXIT_CONFIG', 3);
}

if (!defined('EXIT_UNKNOWN')) {
    define('EXIT_UNKNOWN', 1);
}

if (!defined('EXIT_ERROR')) {
    define('EXIT_ERROR', 1);
}

if (!defined('EXIT_SUCCESS')) {
    define('EXIT_SUCCESS', 0);
}

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Set debug mode
define('CI_DEBUG', true);

// Bypass intl extension requirement for development
if (!extension_loaded('intl')) {
    // Create a mock Locale class if it doesn't exist
    if (!class_exists('Locale')) {
        class Locale {
            public static function getDefault() {
                return 'en';
            }
            public static function acceptFromHttp($header) {
                return 'en';
            }
        }
    }
} 