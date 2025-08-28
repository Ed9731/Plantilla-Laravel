<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    use HasFactory;

    protected $fillable = ['name','document','phone','email','status'];
    protected $casts = ['status' => 'boolean'];

    public function sales() { return $this->hasMany(Sale::class); }
}
