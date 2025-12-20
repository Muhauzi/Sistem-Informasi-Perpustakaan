<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MstLocation extends Model
{
    use HasFactory;

    protected $table = 'mst_locations';
    protected $primaryKey = 'location_id';

    protected $fillable = ['location_name'];

    public function items()
    {
        return $this->hasMany(Item::class, 'location_id');
    }
}