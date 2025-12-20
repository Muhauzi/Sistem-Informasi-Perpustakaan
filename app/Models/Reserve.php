<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserve extends Model
{
    use HasFactory;

    protected $primaryKey = 'reserve_id';

    protected $fillable = [
        'member_id', 'biblio_id', 'reserve_date', 'status'
    ];

    protected $casts = [
        'reserve_date' => 'datetime',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id', 'member_id');
    }

    public function biblio()
    {
        return $this->belongsTo(Biblio::class, 'biblio_id');
    }
}