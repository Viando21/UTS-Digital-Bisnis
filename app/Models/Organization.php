<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'logo_url', 'created_by', 'updated_by', 'is_active'];

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function reviews()
    {
        return $this->hasManyThrough(Review::class, Event::class);
    }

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
