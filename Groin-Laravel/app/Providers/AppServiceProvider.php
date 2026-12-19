<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $forwardedHost = request()->header('X-Forwarded-Host')
            ?: request()->header('X-Original-Host');
        $forwardedProto = request()->header('X-Forwarded-Proto');

        if ($forwardedHost) {
            $host = trim(explode(',', $forwardedHost)[0]);
            $scheme = $forwardedProto ? trim(explode(',', $forwardedProto)[0]) : 'https';
            URL::forceRootUrl($scheme . '://' . $host);
            URL::forceScheme($scheme);
        } elseif ($forwardedProto === 'https') {
            URL::forceScheme('https');
        }
    }
}