<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class blog_images extends Model
{
    use HasFactory;

    protected $fillable = [
        'blog_id',
        'image_id',
    ];

    public function images()
    {
        return $this->belongsTo(images::class, 'image_id');
    }

    public function blogs()
    {
        return $this->belongsTo(blogs::class, 'blog_id');
    }
}