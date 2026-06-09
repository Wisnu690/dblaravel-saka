<?php

namespace App\Models;
use App\Models\Item;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'description'
    ];

    public function items()
    {
        return $this->hasMany(Item::class);
    }
}