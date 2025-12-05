<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Errors extends BaseConfig
{
    /**
     * --------------------------------------------------------------------------
     * Display Debug Backtraces
     * --------------------------------------------------------------------------
     *
     * If true, then a full page backtrace will be displayed along with the
     * error. If false, then a simple generic message will be shown instead.
     */
    public bool $log = true;

    /**
     * --------------------------------------------------------------------------
     * Error Logging Threshold
     * --------------------------------------------------------------------------
     *
     * You can enable error logging by setting a threshold over zero. The
     * threshold determines what gets logged. Threshold options are:
     *
     * Log Levels:
     *  0 = Disables logging, Error logging TURNED OFF
     *  1 = Emergency Messages - System is unusable
     *  2 = Alert Messages - Action must be taken immediately
     *  3 = Critical Messages - Application component unavailable, unexpected exception.
     *  4 = Runtime Errors - Don't need immediate action, but should be monitored.
     *  5 = Warnings - Exceptional occurrences that are not errors.
     *  6 = Notices - Normal but significant events.
     *  7 = Info - Interesting events.
     *  8 = Debug - Detailed debug information.
     *  9 = All Messages
     *
     * You can also pass an array with threshold levels to show individual error types
     *
     *     array(1, 2, 3, 8) = Emergency, Alert, Critical, and Debug messages
     *
     * For a live site you'll usually only enable Errors (1) to be logged otherwise
     * your log files will fill up very fast.
     */
    public int $threshold = 4;

    /**
     * --------------------------------------------------------------------------
     * Error Views Directory Path
     * --------------------------------------------------------------------------
     *
     * This is the path to the directory that contains the 'cli' and 'html'
     * subdirectories used in displaying errors.
     */
    public string $errorViewPath = APPPATH . 'Views/errors/';

    /**
     * --------------------------------------------------------------------------
     * Log Directory Path
     * --------------------------------------------------------------------------
     *
     * Leave this BLANK unless you would like to set something other than the default
     * system/logs/ directory. Use a full server path with trailing slash.
     */
    public string $logPath = '';

    /**
     * --------------------------------------------------------------------------
     * Log File Extension
     * --------------------------------------------------------------------------
     *
     * The default filename extension for log files. The default 'php' allows for
     * protecting the log files via basic scripting, when they are to be stored
     * under a publicly accessible directory.
     *
     * Note: Leaving it blank will default to 'log'.
     */
    public string $logFileExtension = '';

    /**
     * --------------------------------------------------------------------------
     * Log File Permissions
     * --------------------------------------------------------------------------
     *
     * The file system permissions to be applied on newly created log files.
     *
     * IMPORTANT: This MUST be an integer (no quotes) and you MUST use octal
     * integer notation (i.e. 0700, 0644, etc.)
     */
    public int $logFilePermissions = 0644;

    /**
     * --------------------------------------------------------------------------
     * Ignore HTTP Status Codes
     * --------------------------------------------------------------------------
     *
     * Ignore logging of HTTP status codes.
     */
    public array $ignoreCodes = [404];

    /**
     * --------------------------------------------------------------------------
     * Error Views
     * --------------------------------------------------------------------------
     *
     * This is the list of the error views. Add as many as you want.
     * Some key names are reserved by CodeIgniter and should not be changed.
     *
     * E.g. The name `error_exception.php` is reserved, and the name
     * `error_404.php` is used for 404 errors.
     *
     * You can change the content of the error views to match your design.
     */
    public array $errorViews = [
        'error_exception' => 'errors/html/error_exception.php',
        'error_404'       => 'errors/html/error_404.php',
        'error_403'       => 'errors/html/error_403.php',
        'error_cli'       => 'errors/html/error_404.php',
        'error_500'       => 'errors/html/error_500.php',
    ];
} 