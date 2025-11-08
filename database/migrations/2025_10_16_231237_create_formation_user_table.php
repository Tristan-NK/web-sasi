<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('formation_user', function (Blueprint $table) {
            // ✅ Rendre user_id nullable si la colonne existe déjà
            if (Schema::hasColumn('formation_user', 'user_id')) {
                $table->foreignId('user_id')->nullable()->change();
            }

            // ✅ Ajouter les colonnes manquantes si besoin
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
            // ✅ Rétablir user_id non nullable en cas de rollback
            if (Schema::hasColumn('formation_user', 'user_id')) {
                $table->foreignId('user_id')->nullable(false)->change();
            }

            // ✅ Supprimer les colonnes ajoutées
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
