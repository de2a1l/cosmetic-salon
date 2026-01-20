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
        Schema::create('okazannaya_uslugi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_seansa')->constrained('seansy')->onDelete('cascade');
            $table->foreignId('id_uslugi')->constrained('uslugi')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('okazannaya_uslugas');
    }
};
