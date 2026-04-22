<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    protected $fillable = ['nama_customer','no_hp','alamat'];

    public function services()
{
    return $this->hasMany(Service::class);
}

public function member()
{
    return $this->belongsTo(Member::class);
}
}
