<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestItem extends Model
{
    protected $table = "requests";

    protected $fillable = [
        'product_id','user_id','qty','status'
    ];

    public function product(){
        return $this->belongsTo(Product::class);
    }
}
