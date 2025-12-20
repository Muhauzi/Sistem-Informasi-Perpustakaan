<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MstPublisher extends Model
{
    use HasFactory;

    protected $table = 'mst_publishers';
    protected $primaryKey = 'publisher_id';

    protected $fillable = ['publisher_name'];

    public function biblios()
    {
        return $this->hasMany(Biblio::class, 'publisher_id');
    }
}