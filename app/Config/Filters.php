<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;
use App\Filters\AdminAuth;

class Filters extends BaseFilters
{
    public array $aliases = [
        'csrf' => CSRF::class,
        'toolbar' => DebugToolbar::class,
        'forcehttps' => ForceHTTPS::class,
        'pagecache' => PageCache::class,
        'performance' => PerformanceMetrics::class,
        'secureheaders' => SecureHeaders::class,
        'adminAuth' => AdminAuth::class,
    ];

    public array $required = [
        'before' => ['forcehttps', 'pagecache'],
        'after' => ['pagecache', 'performance', 'toolbar'],
    ];

    // CSRF est appliqué aux routes de connexion et d'administration uniquement.
    // Les formulaires publics existants ne sont donc pas impactés.
    public array $globals = [
        'before' => [],
        'after' => ['secureheaders'],
    ];

    public array $methods = [];
    public array $filters = [];
}
