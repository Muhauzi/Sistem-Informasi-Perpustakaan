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
        Schema::create('items', function (Blueprint $table) {
            $table->id('item_id');
            $table->foreignId('biblio_id')->constrained('biblios', 'biblio_id')->onDelete('cascade');
            
            // Barcode buku (Kunci utama transaksi fisik)
            $table->string('item_code', 20)->unique(); 
            $table->string('inventory_code', 50)->nullable();
            
            // Relasi Lokasi & Status
            $table->foreignId('location_id')->nullable()->constrained('mst_locations', 'location_id');
            $table->foreignId('item_status_id')->default(1)->constrained('mst_item_statuses', 'item_status_id');
            
            $table->timestamps();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('items');
    }
};
