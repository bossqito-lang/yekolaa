<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Routing extends BaseConfig
{
    /**
     * The list of route files to be loaded.
     *
     * @var array
     */
    public array $routeFiles = [
        APPPATH . 'Config/Routes.php',
    ];

    /**
     * Prioritized routes.
     *
     * @var array
     */
    public array $prioritize = [];

    /**
     * Enable auto-routing (Improved).
     *
     * @var bool
     */
    public bool $autoRoute = false;

    /**
     * Enable legacy auto-routing.
     *
     * @var bool
     */
    public bool $autoRouteLegacy = false;

    /**
     * Default namespace for controllers.
     *
     * @var string
     */
    public string $defaultNamespace = 'App\\Controllers';

    /**
     * Default controller to use.
     *
     * @var string
     */
    public string $defaultController = 'Home';

    /**
     * Default method to use.
     *
     * @var string
     */
    public string $defaultMethod = 'index';

    /**
     * Translate URI dashes to underscores.
     *
     * @var bool
     */
    public bool $translateURIDashes = false;

    /**
     * 404 override.
     *
     * @var string|null
     */
    public ?string $override404 = null;

    /**
     * URI dash translation.
     *
     * @var bool
     */
    public bool $useDefinedRoutesOnly = false;
} 