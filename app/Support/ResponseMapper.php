<?php
// app/Support/ResponseMapper.php
namespace App\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Models\ResponseMapping;

class ResponseMapper
{
    public static function build(string $endpoint, array $context, $apiTokenId = null): array
    {
        $rows = ResponseMapping::forEndpoint($endpoint, $apiTokenId)->get();
        if ($rows->isEmpty()) {
            return $context; // fallback
        }

        $out = [];
        $seen = []; // avoid overwriting a key set by token-specific mapping

        foreach ($rows as $row) {
            // Skip if a token-specific row has already set this key
            if (isset($seen[$row->key])) {
                continue;
            }

            $value = self::resolveSource($row->source_path, $context);

            if (is_null($value) && $row->default_value !== null) {
                $value = self::decodeDefault($row->default_value, $row->cast);
            }

            if (!is_null($row->transform)) {
                $value = self::applyTransform($value, $row->transform, $context);
            }

            if (!is_null($row->cast)) {
                $value = self::castValue($value, $row->cast);
            }

            Arr::set($out, $row->key, $value);
            $seen[$row->key] = true;
        }

        return $out;
    }

    protected static function resolveSource(string $path, array $context)
    {
        if (Str::startsWith($path, '=')) {
            return Str::substr($path, 1);
        }
        return data_get($context, $path);
    }

    protected static function decodeDefault(string $raw, ?string $cast)
    {
        if (in_array($cast, ['array','object'], true)) {
            $decoded = json_decode($raw, true);
            return $cast === 'object' ? (object) ($decoded ?? []) : ($decoded ?? []);
        }
        return $raw;
    }

    protected static function castValue($value, string $cast)
    {
        return match ($cast) {
            'string' => is_scalar($value) ? (string)$value : json_encode($value),
            'int'    => (int) $value,
            'float'  => (float) $value,
            'bool'   => filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? (bool)$value,
            'array'  => is_array($value) ? $value : (array) $value,
            'object' => is_object($value) ? $value : (object) $value,
            default  => $value,
        };
    }

    protected static function applyTransform($value, string $transform, array $context)
    {
        if (Str::startsWith($transform, 'date:')) {
            $fmt = Str::after($transform, 'date:');
            try { return \Carbon\Carbon::parse($value)->format($fmt); } catch (\Throwable) { return $value; }
        }

        if (Str::startsWith($transform, 'concat:')) {
            $tpl = Str::after($transform, 'concat:');
            // enable {value} and {path.to.anything} tokens
            $tpl = preg_replace_callback('/\{([^\}]+)\}/', function($m) use ($value, $context) {
                return $m[1] === 'value' ? (string)$value : (string)data_get($context, $m[1], '');
            }, $tpl);
            return $tpl;
        }

        return match ($transform) {
            'lower' => is_string($value) ? Str::lower($value) : $value,
            'upper' => is_string($value) ? Str::upper($value) : $value,
            'title' => is_string($value) ? Str::title($value) : $value,
            'trim'  => is_string($value) ? trim($value) : $value,
            'bool'  => self::castValue($value, 'bool'),
            'json'  => json_encode($value),
            default => $value,
        };
    }
}


