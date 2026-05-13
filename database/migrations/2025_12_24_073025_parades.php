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
        Schema::create('parades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ruta_id')->constrained('rutes')->onDelete('cascade');
            $table->integer('ordre');
            $table->string('lloc');
            $table->time('hora_aprox')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
