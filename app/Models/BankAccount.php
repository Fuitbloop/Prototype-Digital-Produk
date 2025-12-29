<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BankAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_name',
        'account_number',
        'account_owner',
        'is_active',
    ];

    // Relasi ke produk (opsional, kalau nanti ingin pakai)
    public function products()
    {
        return $this->hasMany(\App\Models\Product::class);
    }
}
