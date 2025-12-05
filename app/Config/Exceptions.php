<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * --------------------------------------------------------------------------
 * EXCEPTION HANDLING
 * --------------------------------------------------------------------------
 *
 * This file contains the configuration for the exception handling.
 */
class Exceptions extends BaseConfig
{
    /**
     * --------------------------------------------------------------------------
     * Log
     * --------------------------------------------------------------------------
     *
     * If true, will log exceptions through the Log library.
     *
     * @var bool
     */
    public bool $log = true;

    /**
     * --------------------------------------------------------------------------
     * Views
     * --------------------------------------------------------------------------
     *
     * This is an array of views that will be used when the exception occurs.
     * The key is the HTTP status code and the value is the name of the view
     * file to use. If you don't have any custom views, you can use the
     * built-in ones by adding a line that looks like this:
     *
     *    '404' => 'CodeIgniter\Exceptions\PageNotFoundException',
     *
     * @var array<string, string>
     */
    public array $views = [
        403 => 'CodeIgniter\Exceptions\PageNotFoundException',
        404 => 'CodeIgniter\Exceptions\PageNotFoundException',
        500 => 'CodeIgniter\Exceptions\PageNotFoundException',
    ];

    /**
     * --------------------------------------------------------------------------
     * Ignore Codes
     * --------------------------------------------------------------------------
     *
     * An array of error codes to ignore. They will be logged but will not
     * be displayed to the user.
     *
     * @var array
     */
    public array $ignoreCodes = [];

    /**
     * --------------------------------------------------------------------------
     * Error Views Directory Path
     * --------------------------------------------------------------------------
     *
     * This is the path to the directory that contains the 'cli' and 'html'
     * directories that hold the views that are used to generate errors.
     *
     * @var string
     */
    public string $errorViewPath = APPPATH . 'Views/errors/';
} 