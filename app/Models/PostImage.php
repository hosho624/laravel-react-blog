<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PostImage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'post_id',
        'path',
    ];

    public function getPathAttribute($value)
    {
        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            \Log::Debug('External image URL detected: ' . $value);
            return $value;
        }
        return asset('storage/' . $value);
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
