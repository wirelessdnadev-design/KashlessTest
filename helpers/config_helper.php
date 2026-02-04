<?php

use App\Models\SystemConfiguration;

if (!function_exists('system_config')) {
    function system_config(string $key, $default = null)
    {
        return SystemConfiguration::get($key, $default);
    }
}

if (!function_exists('system_config_set')) {
    function system_config_set(string $key, $value): void
    {
        SystemConfiguration::set($key, $value);
    }
}

function system_config_group(string $group)
{
    return SystemConfiguration::getByGroup($group);
}
