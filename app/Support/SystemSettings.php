<?php

namespace App\Support;

class SystemSettings
{
    private const DEFAULTS = [
        'company_name' => 'Scan2Freight Logistics Pvt. Ltd.',
        'tax_id' => '03AAACS2349F1Z2',
        'email' => 'info@scan2freight.com',
        'quote_notification_email' => 'info@scan2freight.com',
        'phone' => '+91 98765 43210',
        'website' => 'https://www.scan2freight.com',
        'address' => 'Scan2Freight Corporate Freight Hub, GT Road, Ludhiana, Punjab 141001, India',
    ];

    public static function path(): string
    {
        return storage_path('app/system_settings.json');
    }

    public static function all(): array
    {
        $path = self::path();
        if (!is_file($path)) {
            return self::DEFAULTS;
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        if (!is_array($decoded)) {
            return self::DEFAULTS;
        }

        return array_merge(self::DEFAULTS, $decoded);
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        $all = self::all();
        return $all[$key] ?? $default;
    }

    public static function save(array $values): void
    {
        $merged = array_merge(self::all(), $values);
        $dir = dirname(self::path());
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents(self::path(), json_encode($merged, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }
}
