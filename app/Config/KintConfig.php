<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * --------------------------------------------------------------------------
 * Kint
 * --------------------------------------------------------------------------
 *
 * We use Kint's `RichRenderer` and `CLIRenderer`. This area contains options
 * that you can set to customize how Kint works for you.
 *
 * @see https://kint-php.github.io/kint/ for details here.
 */
class KintConfig extends BaseConfig
{
    /*
     |--------------------------------------------------------------------------
     | Global Settings
     |--------------------------------------------------------------------------
     */

    /**
     * @var array
     */
    public array $plugins = [];

    /**
     * @var int
     */
    public int $maxDepth = 6;

    /**
     * @var bool
     */
    public bool $displayCalledFrom = true;

    /**
     * @var bool
     */
    public bool $expanded = false;

    /*
     |--------------------------------------------------------------------------
     | RichRenderer Settings
     |--------------------------------------------------------------------------
     */

    /**
     * @var string
     */
    public string $theme = 'aante-light.css';

    /**
     * @var bool
     */
    public bool $folder = false;

    /**
     * @var int
     */
    public int $sort = 1;

    /**
     * @var string
     */
    public string $output = 'html';

    /*
     |--------------------------------------------------------------------------
     | CLI Settings
     |--------------------------------------------------------------------------
     */

    /**
     * @var bool
     */
    public bool $cliColors = true;

    /**
     * @var int
     */
    public int $cliForceUtf8 = false;

    /**
     * @var int
     */
    public int $cliDetectWidth = true;

    /**
     * @var int
     */
    public int $cliMinWidth = 40;
} 