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
    Schema::create('apropos', function (Blueprint $table) {
        $table->id();
        $table->string('titre')->nullable();
        $table->longText('histoire')->nullable();
        $table->longText('vision')->nullable();
        $table->longText('mot_dg')->nullable();
        $table->string('image_dg')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apropos');
    }
};
