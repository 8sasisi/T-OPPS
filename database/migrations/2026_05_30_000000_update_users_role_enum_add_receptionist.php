<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $connection = Schema::getConnection()->getDriverName();
        
        if ($connection === 'mysql') {
            // Make phone nullable for existing users (MySQL only)
            DB::statement("ALTER TABLE `users` MODIFY `phone` VARCHAR(20) UNIQUE NULL");
            
            DB::statement("ALTER TABLE `users` MODIFY `role` enum('patient','staff','receptionist','admin') NOT NULL DEFAULT 'patient'");
            DB::table('users')->where('role', 'staff')->update(['role' => 'receptionist']);
            DB::statement("ALTER TABLE `users` MODIFY `role` enum('patient','receptionist','admin') NOT NULL DEFAULT 'patient'");
        } else {
            // For SQLite/testing - the column is already a string type
            DB::table('users')->where('role', 'staff')->update(['role' => 'receptionist']);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `users` MODIFY `role` enum('patient','staff','admin') NOT NULL DEFAULT 'patient'");
        }

        DB::table('users')->where('role', 'receptionist')->update(['role' => 'staff']);
    }
};
