<?php

use App\Services\MediaStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

if (! function_exists('media_url')) {
    function media_url(?string $path): ?string
    {
        return MediaStorage::url($path);
    }
}

if (! function_exists('asset_cdn')) {
    /**
     * Frontend asset URL: CDN when ASSET_CDN is enabled, otherwise a local asset path.
     */
    function asset_cdn(string $key, ?string $local = null): string
    {
        if (config('cdn.assets.enabled', true)) {
            return (string) config("cdn.assets.{$key}", $local ?? '');
        }

        return $local ? asset($local) : (string) config("cdn.assets.{$key}", '');
    }
}

if (! function_exists('list_per_page')) {
    /**
     * Safe per-page size for list endpoints (10 / 25 / 50).
     */
    function list_per_page(?Request $request = null): int
    {
        $request ??= request();
        $perPage = (int) $request->input('per_page', 10);

        return in_array($perPage, [10, 25, 50], true) ? $perPage : 10;
    }
}

if (! function_exists('apply_safe_sort')) {
    /**
     * Apply a whitelist-safe ORDER BY from request sort/direction params.
     *
     * @param  Builder<\Illuminate\Database\Eloquent\Model>  $query
     * @param  list<string>  $allowed
     * @return Builder<\Illuminate\Database\Eloquent\Model>
     */
    function apply_safe_sort(Builder $query, array $allowed, string $default = 'id', string $defaultDir = 'desc'): Builder
    {
        $sort = request('sort');
        $direction = strtolower((string) request('direction', $defaultDir)) === 'asc' ? 'asc' : 'desc';
        $column = in_array($sort, $allowed, true) ? $sort : $default;

        return $query->orderBy($column, $direction);
    }
}
