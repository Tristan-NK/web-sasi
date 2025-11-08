<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('formation_user', function (Blueprint $table) {
            if (!Schema::hasColumn('formation_user', 'nom')) {
                $table->string('nom');
            }

            if (!Schema::hasColumn('formation_user', 'email')) {
                $table->string('email');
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
        });
    }
};
