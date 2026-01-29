<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceCategory extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'image'];

    public function services()
    {
        return $this->hasMany(Service::class);
    }
}
