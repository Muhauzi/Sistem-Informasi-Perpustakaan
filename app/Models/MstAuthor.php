<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MstAuthor extends Model
{
    use HasFactory;

    protected $table = 'mst_authors';
    protected $primaryKey = 'author_id';

    protected $fillable = ['author_name'];

    // Relasi: Many-to-Many dengan Biblio (Buku)
    public function biblios()
    {
        return $this->belongsToMany(Biblio::class, 'biblio_author', 'author_id', 'biblio_id')
                    ->withPivot('level'); // Mengambil data 'level' (Primary/Additional)
    }
}