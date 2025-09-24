<?php

namespace App\Services\Bling;

use App\Models\Company;
use Illuminate\Support\Facades\Config;

class LoggingService
{
    public static function configLogByApiKey(Company $company, string $routeName, string $driver = 'single', string $level = 'debug', int $days = 30): void
    {
        Config::set('logging.channels.bling.driver', $driver);
        Config::set('logging.channels.bling.level', $level);
        Config::set('logging.channels.bling.path', storage_path("logs/bling/{$company->id}/{$company->apiKey}/{$routeName}.log"));

        if ($driver === 'daily')
            Config::set('logging.channels.bling.days', $days);
    }
}