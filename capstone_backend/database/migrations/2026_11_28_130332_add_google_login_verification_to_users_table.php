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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'google_login_code')) {
                $table->string('google_login_code', 6)->nullable();
            }
            if (!Schema::hasColumn('users', 'google_code_expires_at')) {
                $table->timestamp('google_code_expires_at')->nullable();
            }
            if (!Schema::hasColumn('users', 'pending_google_id')) {
                $table->string('pending_google_id')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['google_login_code', 'google_code_expires_at', 'pending_google_id']);
        });
    }
};
