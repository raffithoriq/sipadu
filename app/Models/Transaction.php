<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Opsional: kalau mau akses kategori langsung
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }


    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    protected $dates = ['taken_at']; // Laravel < 8
    // atau (Laravel 8+ secara otomatis mem-cast timestamp)
    protected $casts = [
        'taken_at' => 'datetime',
    ];
}
