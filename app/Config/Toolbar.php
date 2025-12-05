<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Toolbar Configuration
 */
class Toolbar extends BaseConfig
{
    /**
     * --------------------------------------------------------------------------
     * Toolbar Collectors
     * --------------------------------------------------------------------------
     *
     * List of toolbar collectors that will be called when Debug Toolbar
     * fires up and collects data from.
     *
     * @var array
     */
    public array $collectors = [];

    /**
     * --------------------------------------------------------------------------
     * Max History
     * --------------------------------------------------------------------------
     *
     * `$maxHistory` sets a limit on the number of past requests that
     * are stored, helping to limit file size. If it is 0, then only
     * the current request's data will be stored.
     *
     * `$maxHistory` = 0 (Default) : Only current request's data.
     * `$maxHistory` = 1 : Current request + 1 previous request.
     * `$maxHistory` = 2 : Current request + 2 previous requests.
     * `$maxHistory` = 3 : Current request + 3 previous requests.
     *
     * @var int
     */
    public int $maxHistory = 0;

    /**
     * --------------------------------------------------------------------------
     * Toolbar Views Path
     * --------------------------------------------------------------------------
     *
     * The full path to the the views that are used by the toolbar.
     * This MUST have a trailing slash.
     *
     * @var string
     */
    public string $viewsPath = SYSTEMPATH . 'Debug/Toolbar/Views/';

    /**
     * --------------------------------------------------------------------------
     * Max Queries
     * --------------------------------------------------------------------------
     *
     * If the Database Collector is enabled, it will log every query that
     * is executed. If there are many queries, this could become a memory
     * issue. To prevent this, you can set a maximum number of queries that
     * can be stored before the oldest ones are deleted.
     *
     * @var int
     */
    public int $maxQueries = 100;
} 