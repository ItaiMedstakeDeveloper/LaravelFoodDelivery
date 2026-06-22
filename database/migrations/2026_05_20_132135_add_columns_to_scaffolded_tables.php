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
        $tables = ['flowers', 'beverages', 'events', 'sales', 'bus_routes', 'areas'];
        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $t) use ($table) {
                if (!Schema::hasColumn($table, 'name')) {
                    $t->string('name')->nullable();
                }
                if (!Schema::hasColumn($table, 'description')) {
                    $t->text('description')->nullable();
                }
                if (!Schema::hasColumn($table, 'image')) {
                    $t->string('image')->nullable();
                }
                if (!Schema::hasColumn($table, 'status')) {
                    $t->string('status')->default('active');
                }
            });
        }

        Schema::table('chats', function (Blueprint $table) {
            if (!Schema::hasColumn('chats', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable();
            }
            if (!Schema::hasColumn('chats', 'receiver_id')) {
                $table->unsignedBigInteger('receiver_id')->nullable();
            }
        });

        Schema::table('messages', function (Blueprint $table) {
            if (!Schema::hasColumn('messages', 'chat_id')) {
                $table->unsignedBigInteger('chat_id')->nullable();
            }
            if (!Schema::hasColumn('messages', 'sender_id')) {
                $table->unsignedBigInteger('sender_id')->nullable();
            }
            if (!Schema::hasColumn('messages', 'message')) {
                $table->text('message')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = ['flowers', 'beverages', 'events', 'sales', 'bus_routes', 'areas'];
        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->dropColumn(['name', 'description', 'image', 'status']);
            });
        }
    }
};
