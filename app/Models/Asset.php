<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'title', 'file_path',
        'thumbnail_path', 'file_type', 'file_size',
        'resolution', 'description', 'download_count', 'is_public',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'download_count' => 'integer',
        'is_public' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function versions()
    {
        return $this->hasMany(AssetVersion::class)->orderBy('version_number', 'desc');
    }

    public function collections()
    {
        return $this->belongsToMany(Collection::class);
    }

    public function shareLinks()
    {
        return $this->morphMany(ShareLink::class, 'shareable');
    }
}
