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
        Schema::table('formation_user', function (Blueprint $table) {
            if (Schema::hasColumn('formation_user', 'titre')) {
                $table->dropColumn('titre');
            }
            if (Schema::hasColumn('formation_user', 'date_debut')) {
                $table->dropColumn('date_debut');
            }
            if (Schema::hasColumn('formation_user', 'date_fin')) {
                $table->dropColumn('date_fin');
            }
            if (Schema::hasColumn('formation_user', 'duree')) {
                $table->dropColumn('duree');
            }
        });
    }

    public function down()
    {
        Schema::table('formation_user', function (Blueprint $table) {
            if (!Schema::hasColumn('formation_user', 'titre')) {
                $table->string('titre')->nullable();
            }
            if (!Schema::hasColumn('formation_user', 'date_debut')) {
                $table->date('date_debut')->nullable();
            }
            if (!Schema::hasColumn('formation_user', 'date_fin')) {
                $table->date('date_fin')->nullable();
            }
            if (!Schema::hasColumn('formation_user', 'duree')) {
                $table->string('duree')->nullable();
            }
        });
    }
};



