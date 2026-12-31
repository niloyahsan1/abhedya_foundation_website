<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use App\Services\AutoTranslationService;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'label',
        'value',
        'value_bn',
        'type',
        'group',
    ];

    /**
     * Clear cache and auto-translate on save.
     */
    protected static function booted(): void
    {
        static::saving(function ($setting) {
            // Keys that shouldn't be auto-translated (e.g. raw emails, URLs, paths, phone/account numbers, numeric stats)
            $nonTranslatable = [
                'site_logo',
                'footer_logo',
                'footer_website_url',
                'contact_email',
                'social_facebook',
                'social_twitter',
                'social_linkedin',
                'social_youtube',
                'donation_bkash_number',
                'donation_nagad_number',
                'donation_rocket_number',
                'stat_projects',
                'stat_beneficiaries',
                'stat_volunteers',
                'stat_districts',
            ];

            if (in_array($setting->key, $nonTranslatable)) {
                return;
            }

            $currentBn = trim((string) ($setting->value_bn ?? ''));
            $englishText = trim((string) ($setting->value ?? ''));

            // Auto-translate if Bangla is empty OR if English value changed while Bangla was not manually edited
            $needsTranslation = false;
            if ($englishText !== '') {
                if ($currentBn === '') {
                    $needsTranslation = true;
                } elseif ($setting->isDirty('value') && ! $setting->isDirty('value_bn')) {
                    $needsTranslation = true;
                }
            }

            if ($needsTranslation) {
                $autoBn = AutoTranslationService::translate($englishText);
                if ($autoBn) {
                    $setting->value_bn = $autoBn;
                }
            }
        });

        static::saved(function ($setting) {
            Cache::forget("site_setting_{$setting->key}");
            Cache::forget("site_setting_{$setting->key}_bn");
        });

        static::deleted(function ($setting) {
            Cache::forget("site_setting_{$setting->key}");
            Cache::forget("site_setting_{$setting->key}_bn");
        });
    }

    /**
     * Retrieve a setting value by key with caching and bilingual support.
     * When locale is 'bn', returns value_bn from the same row if it's not empty,
     * otherwise falls back to value (English).
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        if (app()->getLocale() === 'bn') {
            $bnValue = Cache::remember("site_setting_{$key}_bn", 86400, function () use ($key) {
                $setting = static::where('key', $key)->first();
                return ($setting && !empty(trim((string) $setting->value_bn))) ? $setting->value_bn : null;
            });

            if ($bnValue !== null) {
                return $bnValue;
            }
        }

        return Cache::remember("site_setting_{$key}", 86400, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();

            return $setting ? $setting->value : $default;
        });
    }

    /**
     * Set a setting value by key and invalidate cache.
     */
    public static function set(string $key, mixed $value, ?string $group = null, ?string $label = null, string $type = 'text'): self
    {
        Cache::forget("site_setting_{$key}");
        Cache::forget("site_setting_{$key}_bn");

        $setting = static::firstOrNew(['key' => $key]);
        $setting->value = $value;
        if ($group) {
            $setting->group = $group;
        }
        if ($label) {
            $setting->label = $label;
        }
        $setting->type = $type;
        $setting->save();

        return $setting;
    }
}
