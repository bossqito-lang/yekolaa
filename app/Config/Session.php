<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Session Configuration
 */
class Session extends BaseConfig
{
    /**
     * --------------------------------------------------------------------------
     * Default Driver
     * --------------------------------------------------------------------------
     *
     * This option controls the default session "driver" that will be used on
     * requests. By default, we will use the lightweight native driver but
     * you may specify any of the other wonderful drivers provided here.
     *
     * Built-in drivers:
     * - CodeIgniter\Session\Handlers\FileHandler
     * - CodeIgniter\Session\Handlers\DatabaseHandler
     * - CodeIgniter\Session\Handlers\MemcachedHandler
     * - CodeIgniter\Session\Handlers\RedisHandler
     *
     * @var string
     */
    public string $driver = 'CodeIgniter\Session\Handlers\FileHandler';

    /**
     * --------------------------------------------------------------------------
     * Cookie Name
     * --------------------------------------------------------------------------
     *
     * This determines the session cookie name that will be used for every
     * session created by CodeIgniter. By default, the cookie name will be
     * 'ci_session', but you can change it to anything you want.
     *
     * @var string
     */
    public string $cookieName = 'ci_session';

    /**
     * --------------------------------------------------------------------------
     * Expiration
     * --------------------------------------------------------------------------
     *
     * The number of SECONDS you want the session to last.
     * Setting to 0 (zero) means expire when the browser is closed.
     *
     * @var int
     */
    public int $expiration = 7200;

    /**
     * --------------------------------------------------------------------------
     * Save Path
     * --------------------------------------------------------------------------
     *
     * The location you want session files to be saved. This is only needed
     * for file sessions.
     *
     * @var string
     */
    public string $savePath = WRITEPATH . 'session';

    /**
     * --------------------------------------------------------------------------
     * Match IP
     * --------------------------------------------------------------------------
     *
     * Whether to match the user's IP address when reading the session data.
     *
     * WARNING: If you're using the database driver, don't forget to update
     * your session table's PRIMARY KEY when changing this setting.
     *
     * @var bool
     */
    public bool $matchIP = false;

    /**
     * --------------------------------------------------------------------------
     * Time to Update
     * --------------------------------------------------------------------------
     *
     * How many seconds between CI regenerating the session ID.
     *
     * @var int
     */
    public int $timeToUpdate = 300;

    /**
     * --------------------------------------------------------------------------
     * Regenerate Destroy
     * --------------------------------------------------------------------------
     *
     * Whether to destroy session data associated with the old session ID
     * when auto-regenerating the session ID. When set to FALSE, the data
     * will be later deleted by the garbage collector.
     *
     * @var bool
     */
    public bool $regenerateDestroy = false;

    /**
     * --------------------------------------------------------------------------
     * Database Group
     * --------------------------------------------------------------------------
     *
     * DB Group for the database session.
     *
     * @var string
     */
    public string $DBGroup = 'default';

    /**
     * --------------------------------------------------------------------------
     * Table Name
     * --------------------------------------------------------------------------
     *
     * DB Table for the database session.
     *
     * @var string
     */
    public string $tableName = 'ci_sessions';

    /**
     * --------------------------------------------------------------------------
     * Store Database Columns
     * --------------------------------------------------------------------------
     *
     * Which columns to store in the database session.
     *
     * @var array
     */
    public array $storeDBColumns = ['id', 'ip_address', 'user_agent', 'timestamp', 'data'];

    /**
     * --------------------------------------------------------------------------
     * Cache DB Group
     * --------------------------------------------------------------------------
     *
     * DB Group for the cache session.
     *
     * @var string
     */
    public string $cacheDBGroup = 'default';

    /**
     * --------------------------------------------------------------------------
     * Cache Table Name
     * --------------------------------------------------------------------------
     *
     * DB Table for the cache session.
     *
     * @var string
     */
    public string $cacheTableName = 'ci_sessions';

    /**
     * --------------------------------------------------------------------------
     * Cache Store DB Columns
     * --------------------------------------------------------------------------
     *
     * Which columns to store in the cache session.
     *
     * @var array
     */
    public array $cacheStoreDBColumns = ['id', 'ip_address', 'user_agent', 'timestamp', 'data'];

    /**
     * --------------------------------------------------------------------------
     * Cache Match IP
     * --------------------------------------------------------------------------
     *
     * Whether to match the user's IP address when reading the cache session data.
     *
     * @var bool
     */
    public bool $cacheMatchIP = false;

    /**
     * --------------------------------------------------------------------------
     * Cache Prefix
     * --------------------------------------------------------------------------
     *
     * Prefix for the cache session.
     *
     * @var string
     */
    public string $cachePrefix = 'ci_session_';

    /**
     * --------------------------------------------------------------------------
     * Cache TTL
     * --------------------------------------------------------------------------
     *
     * Time to live for the cache session.
     *
     * @var int
     */
    public int $cacheTTL = 7200;
} 