<?php

namespace Config;

use CodeIgniter\Modules\Modules as BaseModules;

/**
 * Modules Configuration.
 *
 * NOTE: This class is required prior to Autoloader instantiation,
 *       and does not extend BaseConfig.
 *
 * @immutable
 */
class Modules extends BaseModules
{
    /**
     * --------------------------------------------------------------------------
     * Enable Auto-Discovery?
     * --------------------------------------------------------------------------
     *
     * If true, then auto-discovery will happen across all elements listed in
     * $aliases below. If false, no auto-discovery will happen at all,
     * giving a slight performance boost.
     *
     * @var bool
     */
    public $enabled = true;

    /**
     * --------------------------------------------------------------------------
     * Enable Auto-Discovery Within Composer Packages?
     * --------------------------------------------------------------------------
     *
     * If true, then auto-discovery will happen across all namespaces within
     * Composer packages as well. If false, auto-discovery will only find
     * modules that are explicitly configured.
     *
     * @var bool
     */
    public $discoverInComposer = true;

    /**
     * --------------------------------------------------------------------------
     * Auto-Discovery of Hooks
     * --------------------------------------------------------------------------
     *
     * If enabled, will auto-discover all of the hooks that are registered
     * with the system.
     *
     * @var bool
     */
    public $discoverInHooks = false;

    /**
     * --------------------------------------------------------------------------
     * Auto-Discovery of Events
     * --------------------------------------------------------------------------
     *
     * If enabled, will auto-discover all of the events that are registered
     * with the system.
     *
     * @var bool
     */
    public $discoverInEvents = false;

    /**
     * --------------------------------------------------------------------------
     * Auto-Discovery of Filters
     * --------------------------------------------------------------------------
     *
     * If enabled, will auto-discover all of the filters that are registered
     * with the system.
     *
     * @var bool
     */
    public $discoverInFilters = false;

    /**
     * --------------------------------------------------------------------------
     * Auto-Discovery of Commands
     * --------------------------------------------------------------------------
     *
     * If enabled, will auto-discover all of the commands that are registered
     * with the system.
     *
     * @var bool
     */
    public $discoverInCommands = false;

    /**
     * --------------------------------------------------------------------------
     * Auto-Discovery of Routes
     * --------------------------------------------------------------------------
     *
     * If enabled, will auto-discover all of the routes that are registered
     * with the system.
     *
     * @var bool
     */
    public $discoverInRoutes = false;

    /**
     * --------------------------------------------------------------------------
     * Auto-Discovery of Services
     * --------------------------------------------------------------------------
     *
     * If enabled, will auto-discover all of the services that are registered
     * with the system.
     *
     * @var bool
     */
    public $discoverInServices = false;

    /**
     * --------------------------------------------------------------------------
     * Auto-Discovery of Views
     * --------------------------------------------------------------------------
     *
     * If enabled, will auto-discover all of the views that are registered
     * with the system.
     *
     * @var bool
     */
    public $discoverInViews = false;

    /**
     * --------------------------------------------------------------------------
     * Auto-Discovery of Config
     * --------------------------------------------------------------------------
     *
     * If enabled, will auto-discover all of the config files that are registered
     * with the system.
     *
     * @var bool
     */
    public $discoverInConfig = false;

    /**
     * --------------------------------------------------------------------------
     * Auto-Discovery of Language
     * --------------------------------------------------------------------------
     *
     * If enabled, will auto-discover all of the language files that are registered
     * with the system.
     *
     * @var bool
     */
    public $discoverInLanguage = false;

    /**
     * --------------------------------------------------------------------------
     * Auto-Discovery of Migrations
     * --------------------------------------------------------------------------
     *
     * If enabled, will auto-discover all of the migrations that are registered
     * with the system.
     *
     * @var bool
     */
    public $discoverInMigrations = false;

    /**
     * --------------------------------------------------------------------------
     * Auto-Discovery of Seeders
     * --------------------------------------------------------------------------
     *
     * If enabled, will auto-discover all of the seeders that are registered
     * with the system.
     *
     * @var bool
     */
    public $discoverInSeeders = false;

    /**
     * --------------------------------------------------------------------------
     * Auto-Discovery of Database
     * --------------------------------------------------------------------------
     *
     * If enabled, will auto-discover all of the database files that are registered
     * with the system.
     *
     * @var bool
     */
    public $discoverInDatabase = false;

    /**
     * --------------------------------------------------------------------------
     * Auto-Discovery of Entities
     * --------------------------------------------------------------------------
     *
     * If enabled, will auto-discover all of the entities that are registered
     * with the system.
     *
     * @var bool
     */
    public $discoverInEntities = false;

    /**
     * --------------------------------------------------------------------------
     * Auto-Discovery of Models
     * --------------------------------------------------------------------------
     *
     * If enabled, will auto-discover all of the models that are registered
     * with the system.
     *
     * @var bool
     */
    public $discoverInModels = false;

    /**
     * --------------------------------------------------------------------------
     * Auto-Discovery of Libraries
     * --------------------------------------------------------------------------
     *
     * If enabled, will auto-discover all of the libraries that are registered
     * with the system.
     *
     * @var bool
     */
    public $discoverInLibraries = false;

    /**
     * --------------------------------------------------------------------------
     * Auto-Discovery of Helpers
     * --------------------------------------------------------------------------
     *
     * If enabled, will auto-discover all of the helpers that are registered
     * with the system.
     *
     * @var bool
     */
    public $discoverInHelpers = false;
} 