<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Biblio extends Model
{
    use HasFactory;

    protected $primaryKey = 'biblio_id';

    protected $fillable = [
        'title', 'edition', 'isbn_issn', 'publisher_id', 
        'publish_year', 'collation', 'classification', 
        'notes', 'image', 'opac_hide'
    ];

    // Relasi ke Penerbit
    public function publisher()
    {
        return $this->belongsTo(MstPublisher::class, 'publisher_id');
    }

    // Relasi Many-to-Many ke Pengarang
    public function authors()
    {
        return $this->belongsToMany(MstAuthor::class, 'biblio_author', 'biblio_id', 'author_id')
                    ->withPivot('level');
    }

    // Relasi ke Item Fisik (Eksemplar)
    public function items()
    {
        return $this->hasMany(Item::class, 'biblio_id');
    }
}
