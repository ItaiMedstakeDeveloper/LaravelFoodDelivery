<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            // Add description column after image if it doesn't exist
            if (!Schema::hasColumn('menus', 'description')) {
                $table->text('description')->nullable()->after('image');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            // Drop description column if it exists
            if (Schema::hasColumn('menus', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};
