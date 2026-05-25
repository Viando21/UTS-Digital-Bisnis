<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'category_id', 'title', 'description', 'date',
        'location', 'price', 'stock', 'poster_path'
        ];

    protected $casts = [
        'date' => 'datetime',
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
    
        
}
