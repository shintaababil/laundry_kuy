<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Member extends Model
{
    use HasFactory;

    protected $table = 'members';

    protected $fillable = [
        'nama_member',
        'diskon', // opsional (misal VIP dapat diskon)
    ];

    /**
     * Relasi ke Customer
     * 1 Member punya banyak Customer
     */
    public function customers()
    {
        return $this->hasMany(Customer::class);
    }
}