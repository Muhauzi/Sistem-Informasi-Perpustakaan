<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('biblios', function (Blueprint $table) {
            $table->id('biblio_id');
            $table->string('title');
            $table->string('edition')->nullable();
            $table->string('isbn_issn', 20)->nullable();
            $table->year('publish_year')->nullable();
            $table->string('collation')->nullable(); // Fisik: 200hlm, 20cm
            $table->string('classification', 20)->nullable(); // DDC
            $table->text('notes')->nullable();
            $table->string('image')->nullable(); // Cover buku
            $table->boolean('opac_hide')->default(false); // Sembunyikan dari public?

            // Relasi Penerbit
            $table->foreignId('publisher_id')->nullable()->constrained('mst_publishers', 'publisher_id');

            $table->timestamps();
        });

        // Tabel Pivot (Many-to-Many) antara Buku dan Pengarang
        Schema::create('biblio_author', function (Blueprint $table) {
            $table->foreignId('biblio_id')->constrained('biblios', 'biblio_id')->onDelete('cascade');
            $table->foreignId('author_id')->constrained('mst_authors', 'author_id')->onDelete('cascade');
            $table->enum('level', ['primary', 'additional'])->default('primary');

            // Composite Primary Key agar tidak ada duplikat pair
            $table->primary(['biblio_id', 'author_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('biblio_author');
        Schema::dropIfExists('biblios');
    }
};
