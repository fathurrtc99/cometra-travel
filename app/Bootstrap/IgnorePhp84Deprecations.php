<?php

namespace App\Bootstrap;

use Illuminate\Contracts\Foundation\Application;

class IgnorePhp84Deprecations
{
    public function bootstrap(Application $app)
    {
        if (PHP_VERSION_ID >= 80400) {
            error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
        }
    }
}
