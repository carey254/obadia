<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dateTime('deadline')->nullable();
            $table->boolean('notification_24h_sent')->default(false);
            $table->boolean('notification_5h_sent')->default(false);
        });
        
        // Add index separately for SQLite compatibility
        if (DB::getDriverName() !== 'sqlite') {
            Schema::table('tasks', function (Blueprint $table) {
                $table->index('deadline');
            });
        } else {
            DB::statement('CREATE INDEX IF NOT EXISTS tasks_deadline_index ON tasks(deadline)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop index if it exists (SQLite compatibility)
        if (DB::getDriverName() === 'sqlite') {
            try {
                DB::statement('DROP INDEX IF EXISTS tasks_deadline_index');
            } catch (\Exception $e) {
                // Index might not exist, ignore
            }
        }
        
        Schema::table('tasks', function (Blueprint $table) {
            if (DB::getDriverName() !== 'sqlite') {
                $table->dropIndex(['deadline']);
            }
            $table->dropColumn(['deadline', 'notification_24h_sent', 'notification_5h_sent']);
        });
    }
};
