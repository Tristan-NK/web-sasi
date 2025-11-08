<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parametres', function (Blueprint $table) {
            $table->id();
            $table->string('nom_site')->nullable();
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('couleur_primaire')->nullable();
            $table->string('couleur_secondaire')->nullable();
            $table->text('a_propos')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parametres');
    }
};
