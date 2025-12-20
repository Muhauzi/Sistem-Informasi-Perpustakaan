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
        // 1. Tipe Anggota
        Schema::create('mst_member_types', function (Blueprint $table) {
            $table->id('member_type_id'); // Primary Key
            $table->string('type_name'); // Mahasiswa, Dosen, Staff
            $table->integer('loan_limit')->default(3); // Max buku
            $table->integer('loan_period_days')->default(7); // Lama pinjam
            $table->timestamps();
        });

        // 2. Pengarang
        Schema::create('mst_authors', function (Blueprint $table) {
            $table->id('author_id');
            $table->string('author_name');
            $table->timestamps();
        });

        // 3. Penerbit
        Schema::create('mst_publishers', function (Blueprint $table) {
            $table->id('publisher_id');
            $table->string('publisher_name');
            $table->timestamps();
        });

        // 4. Lokasi Rak
        Schema::create('mst_locations', function (Blueprint $table) {
            $table->id('location_id');
            $table->string('location_name'); // Rak A1, Lantai 2
            $table->timestamps();
        });

        // 5. Status Item
        Schema::create('mst_item_statuses', function (Blueprint $table) {
            $table->id('item_status_id');
            $table->string('status_name'); // Available, Loaned, Missing
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('mst_item_statuses');
        Schema::dropIfExists('mst_locations');
        Schema::dropIfExists('mst_publishers');
        Schema::dropIfExists('mst_authors');
        Schema::dropIfExists('mst_member_types');
    }
};
