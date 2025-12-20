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
        Schema::create('reserves', function (Blueprint $table) {
            $table->id('reserve_id');
            
            // Reservasi dilakukan oleh Member
            $table->string('member_id');
            $table->foreign('member_id')->references('member_id')->on('members')->onDelete('cascade');
            
            // Reservasi dilakukan pada JUDUL BUKU (Biblio), bukan Item fisik tertentu
            $table->foreignId('biblio_id')->constrained('biblios', 'biblio_id')->onDelete('cascade');
            
            $table->dateTime('reserve_date');
            $table->enum('status', ['pending', 'available', 'cancelled', 'closed'])->default('pending');
            
            $table->timestamps();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('reserves');
    }
};
