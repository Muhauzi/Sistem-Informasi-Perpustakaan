<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MstMemberType extends Model
{
    use HasFactory;

    protected $table = 'mst_member_types';
    protected $primaryKey = 'member_type_id';
    
    protected $fillable = [
        'type_name',
        'loan_limit',
        'loan_period_days'
    ];

    // Relasi: Satu tipe punya banyak member
    public function members()
    {
        return $this->hasMany(Member::class, 'member_type_id');
    }
}