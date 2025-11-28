<?php
// app/Models/ResponseMapping.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class ResponseMapping extends Model
{
    protected $fillable = [
        'endpoint','api_token_id','key','source_path','transform','cast','default_value','sort_order','is_active'
    ];

    protected $casts = [
        'is_active' => 'bool',
        'sort_order' => 'int',
        'api_token_id' => 'string',
    ];

    public function scopeForEndpoint(Builder $q, string $endpoint, $apiTokenId = null): Builder
    {
        $q = $q->where('endpoint', $endpoint)
            ->where('is_active', true);

        // Pull both token-specific and global rows when a token is present.
        if ($apiTokenId) {
            $q->where(function ($qq) use ($apiTokenId) {
                $qq->where('api_token_id', $apiTokenId);
//                    ->orWhereNull('api_token_id'); // global fallback
            })
                // token-specific rows first, then global; then sort_order
                ->orderByRaw('CASE WHEN api_token_id IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('sort_order');
        } else {
            // No token => only global
            $q->whereNull('api_token_id')->orderBy('sort_order');
        }

        return $q;
    }
}

