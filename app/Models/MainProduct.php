<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MainProduct extends Model
{
    protected $fillable = ['name'];


public function subProducts()
{
    return $this->hasMany(NewProduct::class, 'main_product_id');
}
}
