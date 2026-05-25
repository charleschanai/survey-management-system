<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'color'];

    public function surveys()
    {
        return $this->hasMany(Survey::class);
    }
}
