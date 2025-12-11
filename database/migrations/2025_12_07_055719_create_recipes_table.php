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
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->string('nama_masakan', 100);
            $table->enum('kategori', ['Sarapan', 'Lauk Utama', 'Dessert']);
            $table->text('bahan_bahan')->nullable();
            $table->text('cara_membuat')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }
// ...

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
