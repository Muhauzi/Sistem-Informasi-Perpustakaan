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
        Schema::create('loans', function (Blueprint $table) {
            $table->id('loan_id');

            // Relasi ke Item (Pakai Barcode/String)
            $table->string('item_code');
            $table->foreign('item_code')->references('item_code')->on('items')->onDelete('cascade');

            // Relasi ke Member (Pakai Member ID/String)
            $table->string('member_id');
            $table->foreign('member_id')->references('member_id')->on('members')->onDelete('cascade');

            // Petugas yang melayani (Admin/Pustakawan) -> User ID
            $table->foreignId('user_id_loan')->nullable()->constrained('users'); // Saat meminjamkan
            $table->foreignId('user_id_return')->nullable()->constrained('users'); // Saat menerima kembali

            $table->dateTime('loan_date');
            $table->date('due_date'); // Tanggal wajib kembali
            $table->dateTime('return_date')->nullable(); // Tanggal fakta kembali
            $table->boolean('is_returned')->default(false);
            $table->integer('renewed')->default(0); // Jumlah perpanjangan

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('loans');
    }
};
