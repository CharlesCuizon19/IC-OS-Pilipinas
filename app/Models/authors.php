<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class authors extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function authors(): HasMany
    {
        return $this->hasMany(authors_channel::class, 'author_id');
    }
}
