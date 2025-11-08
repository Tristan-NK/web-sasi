<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('formation_user', function (Blueprint $table) {
            // Vérifie chaque colonne avant de la créer
            if (!Schema::hasColumn('formation_user', 'nom')) {
                $table->string('nom')->nullable();
            }
            if (!Schema::hasColumn('formation_user', 'email')) {
                $table->string('email')->nullable();
            }
            if (!Schema::hasColumn('formation_user', 'numero')) {
                $table->string('numero')->nullable();
            }
            if (!Schema::hasColumn('formation_user', 'message')) {
                $table->text('message')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('formation_user', function (Blueprint $table) {
            if (Schema::hasColumn('formation_user', 'nom')) {
                $table->dropColumn('nom');
            }
            if (Schema::hasColumn('formation_user', 'email')) {
                $table->dropColumn('email');
            }
            if (Schema::hasColumn('formation_user', 'numero')) {
                $table->dropColumn('numero');
            }
            if (Schema::hasColumn('formation_user', 'message')) {
                $table->dropColumn('message');
            }
        });
    }
};
