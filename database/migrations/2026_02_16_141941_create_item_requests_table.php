<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('item_requests', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('nrp');
        $table->string('jabatan');
        $table->string('no_telp');
        $table->string('email');
        $table->foreignId('item_id')->constrained()->cascadeOnDelete();
        $table->integer('jumlah');
        $table->text('alasan');
        $table->string('lama_pinjam');
        $table->enum('status', ['pending','approved','rejected'])->default('pending');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_requests');
    }
};
