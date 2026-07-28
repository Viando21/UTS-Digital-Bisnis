<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'organization_id', 'category_id', 'title', 'description', 'date',
        'location', 'price', 'stock', 'poster_path', 'is_approved'
    ];

    protected $casts = [
        'date' => 'datetime',
        'is_approved' => 'boolean',
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        if (!$this->poster_path) {
            return null;
        }

        $path = storage_path('app/public/' . $this->poster_path);

        return file_exists($path)
            ? asset('storage/' . $this->poster_path)
            : null;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function averageRating()
    {
        return $this->reviews()->avg('rating');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }
}
