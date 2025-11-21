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
        $driver = Schema::getConnection()->getDriverName();
        
        if ($driver === 'sqlite') {
            // SQLite doesn't support MODIFY COLUMN or ENUM
            // Since SQLite stores as text, the application layer validation will handle it
            // No database changes needed for SQLite - validation happens in the controller
        } else {
            // MySQL/MariaDB - Modify the enum to include 'unpaid' status
            DB::statement("ALTER TABLE tasks MODIFY COLUMN status ENUM('pending', 'unpaid', 'paid') DEFAULT 'pending'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();
        
        if ($driver === 'sqlite') {
            // SQLite - no action needed as it doesn't enforce ENUM
            // But we can update data to be safe
            DB::table('tasks')->where('status', 'unpaid')->update(['status' => 'pending']);
        } else {
            // MySQL/MariaDB - Revert back to original enum values
            // First, update any 'unpaid' status to 'pending' to avoid data loss
            DB::table('tasks')->where('status', 'unpaid')->update(['status' => 'pending']);
            
            // Then modify the enum back
            DB::statement("ALTER TABLE tasks MODIFY COLUMN status ENUM('pending', 'paid') DEFAULT 'pending'");
        }
    }
};
