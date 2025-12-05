<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Cookie Configuration
 */
class Cookie extends BaseConfig
{
    /**
     * --------------------------------------------------------------------------
     * Default Expiration
     * --------------------------------------------------------------------------
     *
     * The number of seconds the cookie should be valid for.
     * Set to 0 for session cookies (until the browser closes).
     *
     * @var int
     */
    public int $expiration = 0;

    /**
     * --------------------------------------------------------------------------
     * Default Path
     * --------------------------------------------------------------------------
     *
     * The path on the server in which the cookie will be available on.
     * If set to '/', the cookie will be available within the entire domain.
     * If set to '/foo/', the cookie will only be available within the /foo/
     * directory and all sub-directories such as /foo/bar/ of domain.
     *
     * @var string
     */
    public string $path = '/';

    /**
     * --------------------------------------------------------------------------
     * Default Domain
     * --------------------------------------------------------------------------
     *
     * The domain that the cookie is available to. To make the cookie
     * available on all subdomains of example.com (including example.com itself)
     * then you would set it to '.example.com'. Although not required, it is
     * highly recommended that you always set this value.
     *
     * @var string
     */
    public string $domain = '';

    /**
     * --------------------------------------------------------------------------
     * Default Secure
     * --------------------------------------------------------------------------
     *
     * Indicates that the cookie should only be transmitted over a secure
     * HTTPS connection from the client. When set to TRUE, the cookie will only
     * be set if a secure connection exists.
     *
     * @var bool
     */
    public bool $secure = false;

    /**
     * --------------------------------------------------------------------------
     * Default HTTP Only
     * --------------------------------------------------------------------------
     *
     * When set to TRUE, the cookie will be made accessible only through the
     * HTTP protocol (and not through JavaScript), which helps to reduce
     * identity theft through XSS attacks.
     *
     * @var bool
     */
    public bool $httponly = true;

    /**
     * --------------------------------------------------------------------------
     * Default SameSite
     * --------------------------------------------------------------------------
     *
     * Controls the value of the SameSite attribute. The options are:
     * - None: No restriction
     * - Lax: Sends the cookie with same-site requests and cross-site top-level navigation GET requests
     * - Strict: Only sends the cookie with same-site requests
     *
     * @var string
     */
    public string $samesite = 'Lax';

    /**
     * --------------------------------------------------------------------------
     * Default Raw
     * --------------------------------------------------------------------------
     *
     * When set to TRUE, the cookie will be sent without URL encoding.
     *
     * @var bool
     */
    public bool $raw = false;

    /**
     * --------------------------------------------------------------------------
     * Default Prefix
     * --------------------------------------------------------------------------
     *
     * The prefix that will be prepended to the cookie name.
     *
     * @var string
     */
    public string $prefix = '';

    /**
     * --------------------------------------------------------------------------
     * Default Expires
     * --------------------------------------------------------------------------
     *
     * The number of seconds the cookie should be valid for.
     * Set to 0 for session cookies (until the browser closes).
     *
     * @var int
     */
    public int $expires = 0;
} 