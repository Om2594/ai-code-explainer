<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CodeSnippet extends Model
{
    protected $fillable = [
        'user_id',
        'language',
        'code',
        'explanation',
        'optimized_code',
        'complexity_analysis',
        'title',
    ];

    protected $casts = [
        'complexity_analysis' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
