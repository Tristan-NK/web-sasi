<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Add columns if they don't exist as nullable, otherwise try to make them nullable
        if (!Schema::hasColumn('formation_user', 'nom')) {
            Schema::table('formation_user', function (Blueprint $table) {
                $table->string('nom')->nullable()->after('user_id');
            });
        } else {
            // Attempt to make existing column nullable (works on MySQL)
            try {
                DB::statement('ALTER TABLE `formation_user` MODIFY `nom` VARCHAR(255) NULL');
            } catch (\Throwable $e) {
                // Ignore - altering column may require doctrine/dbal or may not be needed
            }
        }

        if (!Schema::hasColumn('formation_user', 'email')) {
            Schema::table('formation_user', function (Blueprint $table) {
                $table->string('email')->nullable()->after('nom');
            });
        } else {
            try {
                DB::statement('ALTER TABLE `formation_user` MODIFY `email` VARCHAR(255) NULL');
            } catch (\Throwable $e) {
                // Ignore
            }
        }
    }

    public function down()
    {
        // Intentionally left minimal: we won't drop or force-change columns on rollback to avoid data loss.
    }
};
