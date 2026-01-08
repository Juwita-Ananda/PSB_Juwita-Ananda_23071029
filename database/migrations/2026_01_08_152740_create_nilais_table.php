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
Schema::create('nilais', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('pendaftaran_id');
    $table->integer('nilai_rapor');
    $table->integer('nilai_tes');
    $table->integer('total');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilais');
    }
};
