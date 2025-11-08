<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
       Schema::create('formations', function (Blueprint $table) {
    $table->id();
    $table->string('titre');
    $table->text('description');
    $table->string('lieu');
    $table->date('date_debut');
    $table->date('date_fin')->nullable();
    $table->string('duree')->nullable();
    $table->boolean('is_published')->default(1);
    $table->timestamps();
    $table->string('image')->nullable()->after('is_published');
 // obligatoire pour pouvoir stocker le chemin de l'image

});

    }

    public function down()
    {
        Schema::dropIfExists('formations');
    }
};
