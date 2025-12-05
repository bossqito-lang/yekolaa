<?php

namespace Config;

use CodeIgniter\Config\BaseService;

/**
 * Services Configuration file.
 *
 * Services are simply other classes/libraries that the system uses
 * to do its job. This is used by CodeIgniter to allow the core of the
 * framework to be swapped out easily without affecting the usage within
 * the rest of your application.
 *
 * This file holds any application-specific services, or service overrides
 * that you might need. An example has been included with the general
 * method format you should use for your service methods. For more examples,
 * see the core Services file at system/Config/Services.php.
 */
class Services extends BaseService
{
    /**
     * UserAgent service
     */
    public static function useragent($config = null, $getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('useragent', $config);
        }

        if ($config === null) {
            $config = new \Config\UserAgents();
        }
        
        return new \CodeIgniter\HTTP\UserAgent($config);
    }

    /**
     * IncomingRequest service
     */
    public static function incomingrequest($config = null, $getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('request', $config);
        }

        $config ??= config(\Config\App::class);
        $userAgent = static::useragent();

        return new \CodeIgniter\HTTP\IncomingRequest(
            $config,
            static::uri(),
            'php://input',
            $userAgent
        );
    }

    /**
     * View service
     */
    public static function view($config = null, $getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('view', $config);
        }

        $config ??= config(\Config\View::class);
        
        return new \CodeIgniter\View\View($config);
    }
} 