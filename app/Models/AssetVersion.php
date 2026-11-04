<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetVersion extends Model
{
    protected $fillable = [
        'asset_id', 'version_number', 'file_path',
        'file_size', 'user_id', 'description',
    ];

    protected $casts = [
        'version_number' => 'integer',
        'file_size' => 'integer',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
