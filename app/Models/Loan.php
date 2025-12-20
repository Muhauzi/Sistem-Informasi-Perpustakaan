<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $primaryKey = 'loan_id';

    protected $fillable = [
        'item_code', 'member_id', 'user_id_loan', 'user_id_return',
        'loan_date', 'due_date', 'return_date', 
        'is_returned', 'renewed'
    ];

    protected $casts = [
        'loan_date' => 'datetime',
        'due_date' => 'date',
        'return_date' => 'datetime',
        'is_returned' => 'boolean',
    ];

    // Relasi ke Item (Menggunakan item_code sebagai key, bukan ID)
    public function item()
    {
        return $this->belongsTo(Item::class, 'item_code', 'item_code');
    }

    // Relasi ke Member (Peminjam)
    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id', 'member_id');
    }

    // Relasi ke Admin yang meminjamkan
    public function loanOfficer()
    {
        return $this->belongsTo(User::class, 'user_id_loan');
    }

    // Relasi ke Admin yang menerima pengembalian
    public function returnOfficer()
    {
        return $this->belongsTo(User::class, 'user_id_return');
    }
}