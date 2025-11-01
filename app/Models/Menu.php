<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['nama','deskripsi','harga','kategori','foto'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}

