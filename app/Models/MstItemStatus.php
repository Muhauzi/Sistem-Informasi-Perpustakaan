<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MstItemStatus extends Model
{
    use HasFactory;

    protected $table = 'mst_item_statuses';
    protected $primaryKey = 'item_status_id';

    protected $fillable = ['status_name'];

    public function items()
    {
        return $this->hasMany(Item::class, 'item_status_id');
    }
}
