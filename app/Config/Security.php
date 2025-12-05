<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Security extends BaseConfig
{
    public string $tokenName = 'csrf_token_name';

    public string $headerName = 'X-CSRF-TOKEN';

    public string $cookieName = 'csrf_cookie_name';

    public int $expire = 7200;

    public bool $regenerate = true;

    public bool $redirect = false;

    public string $samesite = 'Lax';

    public bool $hash = false;

    public bool $csrfProtection = true;

    public bool $tokenRandomize = false;

    public bool $tokenRegenerate = true;

    public bool $redirectOnFailure = false;

    public string $redirectUrl = '';

    public bool $csrfExclude = false;

    public array $csrfExcludeURIs = [];

    public bool $csrfRegenerate = true;

    public bool $csrfRedirect = false;

    public string $csrfRedirectURL = '';

    public bool $csrfRegenerateRedirect = false;

    public string $csrfRegenerateRedirectURL = '';

    public bool $csrfCookieSecure = false;

    public bool $csrfCookieHttpOnly = true;

    public string $csrfCookiePath = '/';

    public string $csrfCookieDomain = '';

    public string $csrfCookieSameSite = 'Lax';

    public int $csrfCookieExpire = 7200;

    public bool $csrfCookieRaw = false;

    public string $csrfCookiePrefix = '';

    public bool $csrfCookieSecureOnly = false;

    public bool $csrfCookieHttpOnlyOnly = true;

    public string $csrfCookieSameSiteOnly = 'Lax';

    public int $csrfCookieExpireOnly = 7200;

    public bool $csrfCookieRawOnly = false;

    public string $csrfCookiePrefixOnly = '';

    public bool $csrfCookieSecureExclude = false;

    public bool $csrfCookieHttpOnlyExclude = true;

    public string $csrfCookieSameSiteExclude = 'Lax';

    public int $csrfCookieExpireExclude = 7200;

    public bool $csrfCookieRawExclude = false;

    public string $csrfCookiePrefixExclude = '';

    public bool $csrfCookieSecureInclude = false;

    public bool $csrfCookieHttpOnlyInclude = true;

    public string $csrfCookieSameSiteInclude = 'Lax';

    public int $csrfCookieExpireInclude = 7200;

    public bool $csrfCookieRawInclude = false;

    public string $csrfCookiePrefixInclude = '';
} 