<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('ALTER TABLE users ADD COLUMN username varchar');
            DB::statement('ALTER TABLE users ADD COLUMN role_id integer');
            DB::statement('CREATE UNIQUE INDEX users_username_unique ON users (username)');

            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique();
            $table->foreignId('role_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('DROP INDEX IF EXISTS users_username_unique');
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn(['username', 'role_id']);
            });

            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
            $table->dropColumn('username');
        });
    }
};
