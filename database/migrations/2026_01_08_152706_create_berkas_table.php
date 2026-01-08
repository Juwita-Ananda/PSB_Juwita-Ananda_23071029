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
Schema::create('berkas', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('pendaftaran_id');
    $table->enum('jenis', ['ijazah','rapor','kk','foto']);
    $table->string('file');
    $table->string('status')->default('menunggu');
    $table->text('catatan')->nullable();
    $table->timestamps();
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berkas');
    }
};
