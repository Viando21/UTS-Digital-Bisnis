<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $fillable = ['name', 'organization_id', 'created_by', 'updated_by'];

    public function penguruses()
    {
        return $this->hasMany(Pengurus::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}
