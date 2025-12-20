<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',
        'qty',
        'start_date',
        'end_date',
        'notes',
        'request',
        'return_date',
        'taken_at',
        'status'
    ];

    protected $casts = [
        'start_date'  => 'date',
        'end_date'    => 'date',
        'return_date' => 'date',
        'taken_at'    => 'datetime',
        'created_at'  => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
