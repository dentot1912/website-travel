<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'discount_type',
        'discount',
        'valid_until',
        'is_used'
    ];

    public function transaction(){
        return $this->hasOne(Transaction::class);
    }

    public function isValid()
    {
        $today = now();
        if ($this->valid_until && $today->gt($this->valid_until)) {
            return false; // Sudah expired
        }

        if ($this->is_used) {
            return false; // Sudah dipakai
        }

        return true; // Masih valid
    }
}
