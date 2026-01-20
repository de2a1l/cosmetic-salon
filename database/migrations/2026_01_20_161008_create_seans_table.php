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
        Schema::create('seansy', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_klienta')->constrained('klienty')->onDelete('cascade');
            $table->foreignId('id_kosmetologa')->constrained('kosmetologs')->onDelete('cascade');
            $table->dateTime('data_nachala');
            $table->dateTime('data_okonchaniya');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seans');
    }
};
