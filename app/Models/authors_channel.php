<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class authors_channel extends Model
{
    use HasFactory;

    protected $fillable = [
        'author_id',
        'blog_id',
    ];

    public function authors(): BelongsTo
    {
        return $this->belongsTo(authors::class, 'author_id');
    }

    public function blogs(): BelongsTo
    {
        return $this->belongsTo(blogs::class, 'blog_id');
    }
}
