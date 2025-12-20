<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $primaryKey = 'item_id';

    protected $fillable = [
        'biblio_id', 'item_code', 'inventory_code', 
        'location_id', 'item_status_id'
    ];

    // Relasi ke Judul Induk (Biblio)
    public function biblio()
    {
        return $this->belongsTo(Biblio::class, 'biblio_id');
    }

    // Relasi ke Status (Available/Loaned)
    public function status()
    {
        return $this->belongsTo(MstItemStatus::class, 'item_status_id');
    }
    
    // Relasi ke Lokasi
    public function location()
    {
        return $this->belongsTo(MstLocation::class, 'location_id');
    }
}