<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $primaryKey = 'member_id';
    public $incrementing = false; // Karena ID adalah string (NIM/Kode)
    protected $keyType = 'string';

    protected $fillable = [
        'member_id',
        'user_id',
        'member_type_id',
        'gender',
        'phone',
        'address',
        'register_date',
        'expiry_date'
    ];

    // Relasi ke User Login (Breeze)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Tipe Anggota
    public function type()
    {
        return $this->belongsTo(MstMemberType::class, 'member_type_id');
    }

    // Relasi ke Peminjaman
    public function loans()
    {
        return $this->hasMany(Loan::class, 'member_id', 'member_id');
    }
}