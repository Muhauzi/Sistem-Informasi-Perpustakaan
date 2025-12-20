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
        Schema::create('members', function (Blueprint $table) {
            // Kita gunakan string agar bisa input NIM/NIP secara manual sebagai ID
            $table->string('member_id', 20)->primary();

            // Relasi ke tabel Users (Login info)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Relasi ke Tipe Anggota (Rules peminjaman)
            // Perhatikan parameter ke-2 constrained menunjuk nama kolom PK custom kita
            $table->foreignId('member_type_id')->constrained('mst_member_types', 'member_type_id');

            $table->enum('gender', ['L', 'P']);
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->date('register_date');
            $table->date('expiry_date');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('members');
    }
};
