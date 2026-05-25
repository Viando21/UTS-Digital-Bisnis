<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $fillable = ['name', 'logo_url'];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        if (!$this->logo_url) {
            return null;
        }

        $path = storage_path('app/public/' . $this->logo_url);

        return file_exists($path)
            ? asset('storage/' . $this->logo_url)
            : null;
    }
}
