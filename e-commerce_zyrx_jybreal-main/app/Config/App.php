<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class App extends BaseConfig
{
    public string $baseURL = 'https://vj1vz540-8080.asse.devtunnels.ms/';
    public array $allowedHostnames = [];
    public string $indexPage = 'index.php';
    public string $uriProtocol = 'REQUEST_URI';
    public bool $forceGlobalSecureRequests = false;
    public array $proxyIPs = [];
    public string $defaultLocale = 'en';
    public array $supportedLocales = ['en'];
    public bool $negotiateLocale = false;
    public string $charset = 'UTF-8';

    // Session Configuration
    public string $sessionDriver = 'CodeIgniter\Session\Handlers\FileHandler';
    public string $sessionCookieName = 'ci_session';
    public int $sessionExpiration = 999999;
    public string $sessionSavePath = WRITEPATH . 'session';
    public bool $sessionMatchIP = false;
    public int $sessionTimeToUpdate = 0;        // matiin regenerate (paling ampuh buat dev)
    public bool $sessionRegenerateDestroy = false;
    public bool $sessionAutoStart = false; // Changed to false to avoid conflicts

    // Cookie Settings
    public string $cookiePrefix = '';
    public string $cookieDomain = '';
    public string $cookiePath = '/';
    public bool $cookieSecure = false;
    public bool $cookieHTTPOnly = true;
    public string $cookieSameSite = 'Lax';

    // Encryption
    public string $encryptionKey = 'x7k9p2m5q8r1t4y7u0i3o6z9c2v5b8n1';

    // Timezone
    public string $appTimezone = 'Asia/Jakarta';

    // CSRF
    public bool $CSRFProtection = false;
    public bool $CSRFTokenRandomize = true;
    public string $CSRFTokenName = 'csrf_test_name';
    public string $CSRFHeaderName = 'X-CSRF-TOKEN';
    public string $CSRFCookieName = 'csrf_cookie_name';
    public int $CSRFExpire = 7200;
    public bool $CSRFRegenerate = true;
    public bool $CSRFRedirect = true;
    public string $CSRFSameSite = 'Lax';

    // Content Security Policy
    public bool $CSPEnabled = false;
    public array $CSP = [];

    // CORS
    public array $cors = [
        'default' => [
            'header' => [
                'Access-Control-Allow-Origin' => '*',
            ],
        ],
        'info' => [
            'GET',
            'OPTIONS',
        ],
    ];
}