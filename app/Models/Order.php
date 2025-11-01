<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['nama_pemesan','menu_id','qty','total','status','tanggal_pesan'];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}

