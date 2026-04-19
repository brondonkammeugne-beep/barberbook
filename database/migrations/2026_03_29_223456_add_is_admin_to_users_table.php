<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cette migration est un doublon sécurisé.
     * La colonne is_admin est déjà gérée par 2026_03_22_103129_add_is_admin_to_users_table.php
     */
    public function up(): void
    {
        // No-op : colonne déjà créée par la migration précédente
        if (!Schema::hasColumn('users', 'is_admin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_admin')->default(false)->after('password');
            });
        }
    }

    public function down(): void
    {
        // No-op
    }
};
