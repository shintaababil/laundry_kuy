<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';

    protected $fillable = [
        'nama_layanan',
        'harga',
        'satuan'
    ];

    // Service bisa dimiliki banyak Member
    public function members()
    {
        return $this->belongsToMany(Member::class, 'member_service');
    }
}