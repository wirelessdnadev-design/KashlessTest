<?php

namespace App\Models;

use App\Traits\HasAudit;
use App\Traits\HasServiceScope;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SystemConfiguration extends Model
{
    use HasUlids,HasAudit, HasServiceScope;

    protected $fillable = [
        'key',
        'label',
        'type',
        'value',
        'description',
        'group',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'options' => 'array',
    ];

    public static function get(string $key, $default = null)
    {
        return Cache::remember("system_config_{$key}", 3600, function () use ($key, $default) {
            $config = self::where('key', $key)->where('is_active', true)->first();

            if (!$config || !$config->value) {
                return $default;
            }

            if ($config->type === 'service') {
                return Service::find($config->value);
            }

            return $config->value;
        });
    }

    public static function getByGroup(string $group)
    {
        $userId = auth()->id();
        return Cache::remember(
            "system_config_group_{$group}_user_{$userId}",
            3600,
            function () use ($group) {

                return self::where('group', $group)
                    ->where('is_active', true)
                    ->orderBy('label')
                    ->get()
                    ->mapWithKeys(function ($config) {

                        if ($config->type === 'service') {
                            $service = Service::with('category')
                                ->applyServiceScope()
                                ->find($config->value);

                            return $service ? ["{$config->group}.{$config->key}" => $service] : [];
                        }

                        return [
                            "{$config->group}.{$config->key}" => $config->value
                        ];
                    });
            }
        );
    }

    public static function set(string $key, $value): void
    {
        $config = self::where('key', $key)->first();
        if ($config) {
            $config->update(['value' => $value]);
            Cache::forget("system_config_{$key}");
        }
    }

    public static function clearCache(): void
    {
        $keys = self::pluck('key');
        foreach ($keys as $key) {
            Cache::forget("system_config_{$key}");
        }
    }

    protected static function boot()
    {
        parent::boot();

        static::saved(function ($config) {
            Cache::forget("system_config_{$config->key}");
        });
    }
}
