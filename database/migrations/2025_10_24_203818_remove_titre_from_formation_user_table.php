<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('formation_user', function (Blueprint $table) {
            if (Schema::hasColumn('formation_user', 'titre')) {
                $table->dropColumn('titre');
            }
        });
    }

    public function down(): void
    {
        Schema::table('formation_user', function (Blueprint $table) {
            $table->string('titre')->nullable();
        });
    }
};
