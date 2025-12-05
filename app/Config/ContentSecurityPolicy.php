<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * --------------------------------------------------------------------------
 * Content Security Policy
 * --------------------------------------------------------------------------
 *
 * Enables the Response's Content Secure Policy to restrict the sources that
 * can be used for images, scripts, CSS files, audio, video, etc. If you do
 * not provide a CSP policy then one will be generated where all content
 * is allowed and this is fine for most web application. If you do want to
 * restrict the sources, you must first understand what a CSP policy is,
 * and then include a policy that suits your web application's needs.
 *
 * For more information, see:
 *   - https://developer.mozilla.org/en-US/docs/Web/HTTP/CSP
 *   - https://content-security-policy.com/
 *
 * @var bool
 */
class ContentSecurityPolicy extends BaseConfig
{
    /**
     * --------------------------------------------------------------------------
     * Report Only
     * --------------------------------------------------------------------------
     *
     * When true, the browser will report violations but will not enforce them.
     * This is useful when you are learning about CSP or testing your CSP
     * implementation.
     *
     * @var bool
     */
    public bool $reportOnly = false;

    /**
     * --------------------------------------------------------------------------
     * Report URI
     * --------------------------------------------------------------------------
     *
     * When a CSP violation occurs, the browser will POST a JSON payload to this
     * URL. You can then collect and analyze the violation data.
     *
     * @var string|null
     */
    public ?string $reportURI = null;

    /**
     * --------------------------------------------------------------------------
     * Style Source
     * --------------------------------------------------------------------------
     *
     * Lists the URLs for loading stylesheets. You can use the '*' wildcard (this
     * is the default value), which will allow all URLs:
     *
     *    public string $styleSrc = "https: 'self' 'unsafe-inline' 'unsafe-eval'";
     *
     *    public string $styleSrc = "*";
     *
     * This will effectively disable CSP for styles while allowing it for other
     * resources.
     *
     * @var string|array
     */
    public $styleSrc = "'self' 'unsafe-inline'";

    /**
     * --------------------------------------------------------------------------
     * Script Source
     * --------------------------------------------------------------------------
     *
     * Lists the URLs for loading scripts. You can use the '*' wildcard (this
     * is the default value), which will allow all URLs:
     *
     *    public string $scriptSrc = "https: 'self' 'unsafe-inline' 'unsafe-eval'";
     *
     *    public string $scriptSrc = "*";
     *
     * This will effectively disable CSP for scripts while allowing it for other
     * resources.
     *
     * @var string|array
     */
    public $scriptSrc = "'self' 'unsafe-inline' 'unsafe-eval'";

    /**
     * --------------------------------------------------------------------------
     * Image Source
     * --------------------------------------------------------------------------
     *
     * Lists the URLs for loading images. You can use the '*' wildcard (this
     * is the default value), which will allow all URLs:
     *
     *    public string $imageSrc = "https: 'self' data:";
     *
     *    public string $imageSrc = "*";
     *
     * This will effectively disable CSP for images while allowing it for other
     * resources.
     *
     * @var string|array
     */
    public $imageSrc = "'self' data: https:";

    /**
     * --------------------------------------------------------------------------
     * Font Source
     * --------------------------------------------------------------------------
     *
     * Lists the URLs for loading fonts. You can use the '*' wildcard (this
     * is the default value), which will allow all URLs:
     *
     *    public string $fontSrc = "https: 'self'";
     *
     *    public string $fontSrc = "*";
     *
     * This will effectively disable CSP for fonts while allowing it for other
     * resources.
     *
     * @var string|array
     */
    public $fontSrc = "'self' data: https:";

    /**
     * --------------------------------------------------------------------------
     * Object Source
     * --------------------------------------------------------------------------
     *
     * Lists the URLs for loading plugins, eg <object>, <embed> or <applet>.
     * You can use the '*' wildcard (this is the default value), which will
     * allow all URLs:
     *
     *    public string $objectSrc = "https: 'self'";
     *
     *    public string $objectSrc = "*";
     *
     * This will effectively disable CSP for objects while allowing it for other
     * resources.
     *
     * @var string|array
     */
    public $objectSrc = "'self'";

    /**
     * --------------------------------------------------------------------------
     * Media Source
     * --------------------------------------------------------------------------
     *
     * Lists the URLs for loading media using the <audio> and <video> elements.
     * You can use the '*' wildcard (this is the default value), which will
     * allow all URLs:
     *
     *    public string $mediaSrc = "https: 'self'";
     *
     *    public string $mediaSrc = "*";
     *
     * This will effectively disable CSP for media while allowing it for other
     * resources.
     *
     * @var string|array
     */
    public $mediaSrc = "'self'";

    /**
     * --------------------------------------------------------------------------
     * Manifest Source
     * --------------------------------------------------------------------------
     *
     * Lists the URLs for application manifest files. You can use the '*'
     * wildcard (this is the default value), which will allow all URLs:
     *
     *    public string $manifestSrc = "https: 'self'";
     *
     *    public string $manifestSrc = "*";
     *
     * This will effectively disable CSP for manifests while allowing it for
     * other resources.
     *
     * @var string|array
     */
    public $manifestSrc = "'self'";

    /**
     * --------------------------------------------------------------------------
     * Frame Source
     * --------------------------------------------------------------------------
     *
     * Lists the URLs that can be used in a <frame> or <iframe>. You can use
     * the '*' wildcard (this is the default value), which will allow all URLs:
     *
     *    public string $frameSrc = "https: 'self'";
     *
     *    public string $frameSrc = "*";
     *
     * This will effectively disable CSP for frames while allowing it for other
     * resources.
     *
     * @var string|array
     */
    public $frameSrc = "'self'";

    /**
     * --------------------------------------------------------------------------
     * Worker Source
     * --------------------------------------------------------------------------
     *
     * Lists the URLs that can be used in a Worker, SharedWorker or
     * ServiceWorker. You can use the '*' wildcard (this is the default value),
     * which will allow all URLs:
     *
     *    public string $workerSrc = "https: 'self'";
     *
     *    public string $workerSrc = "*";
     *
     * This will effectively disable CSP for workers while allowing it for other
     * resources.
     *
     * @var string|array
     */
    public $workerSrc = "'self'";

    /**
     * --------------------------------------------------------------------------
     * Connect Source
     * --------------------------------------------------------------------------
     *
     * Lists the URLs that can be loaded using script interfaces (Ajax, WebSocket
     * or EventSource). You can use the '*' wildcard (this is the default value),
     * which will allow all URLs:
     *
     *    public string $connectSrc = "https: 'self'";
     *
     *    public string $connectSrc = "*";
     *
     * This will effectively disable CSP for connections while allowing it for
     * other resources.
     *
     * @var string|array
     */
    public $connectSrc = "'self'";

    /**
     * --------------------------------------------------------------------------
     * Default Source
     * --------------------------------------------------------------------------
     *
     * The default policy for loading resources such as JavaScript, Images, CSS,
     * Font's, AJAX requests, Frames, HTML5 Media. You can use the '*' wildcard
     * (this is the default value), which will allow all URLs:
     *
     *    public string $defaultSrc = "https: 'self'";
     *
     *    public string $defaultSrc = "*";
     *
     * This will effectively disable CSP for all resources while allowing it for
     * other resources.
     *
     * @var string|array
     */
    public $defaultSrc = "'self'";

    /**
     * --------------------------------------------------------------------------
     * Base URI
     * --------------------------------------------------------------------------
     *
     * Lists the URLs that can be used in the <base> tag. You can use the '*'
     * wildcard (this is the default value), which will allow all URLs:
     *
     *    public string $baseURI = "https: 'self'";
     *
     *    public string $baseURI = "*";
     *
     * This will effectively disable CSP for base URIs while allowing it for
     * other resources.
     *
     * @var string|array
     */
    public $baseURI = "'self'";

    /**
     * --------------------------------------------------------------------------
     * Child Source
     * --------------------------------------------------------------------------
     *
     * Lists the URLs that can be used in the <frame> and <iframe> elements.
     * You can use the '*' wildcard (this is the default value), which will
     * allow all URLs:
     *
     *    public string $childSrc = "https: 'self'";
     *
     *    public string $childSrc = "*";
     *
     * This will effectively disable CSP for child sources while allowing it for
     * other resources.
     *
     * @var string|array
     */
    public $childSrc = "'self'";

    /**
     * --------------------------------------------------------------------------
     * Form Action
     * --------------------------------------------------------------------------
     *
     * Lists the URLs that can be used as the target of a form submissions
     * from a given context. You can use the '*' wildcard (this is the default
     * value), which will allow all URLs:
     *
     *    public string $formAction = "https: 'self'";
     *
     *    public string $formAction = "*";
     *
     * This will effectively disable CSP for form actions while allowing it for
     * other resources.
     *
     * @var string|array
     */
    public $formAction = "'self'";

    /**
     * --------------------------------------------------------------------------
     * Frame Ancestors
     * --------------------------------------------------------------------------
     *
     * Lists the URLs that can embed the current page. You can use the '*'
     * wildcard (this is the default value), which will allow all URLs:
     *
     *    public string $frameAncestors = "https: 'self'";
     *
     *    public string $frameAncestors = "*";
     *
     * This will effectively disable CSP for frame ancestors while allowing it
     * for other resources.
     *
     * @var string|array
     */
    public $frameAncestors = "'self'";

    /**
     * --------------------------------------------------------------------------
     * Upgrade Insecure Requests
     * --------------------------------------------------------------------------
     *
     * Will be added to the policy. It ensures that all the insecure HTTP
     * requests are automatically converted to HTTPS.
     *
     * @var bool
     */
    public bool $upgradeInsecureRequests = false;
} 