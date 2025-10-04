<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class blogs extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'category_id',
        'cover_image_id',
    ];

    public function categories()
    {
        return $this->belongsTo(categories::class, 'category_id');
    }

    public function images()
    {
        return $this->belongsTo(images::class, 'cover_image_id');
    }

    public function blogs(): HasOne
    {
        return $this->hasOne(blogs::class, 'blog_id');
    }

    public function blog_images(): HasMany
    {
        return $this->hasMany(blog_images::class, 'blog_id');
    }

    public function authors_channel(): HasMany
    {
        return $this->hasMany(authors_channel::class, 'blog_id');
    }

    public function authors(): HasMany
    {
        return $this->hasMany(authors::class, 'id', 'author_id')->using(authors_channel::class);
    }
}
