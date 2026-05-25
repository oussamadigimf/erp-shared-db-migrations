<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Consecutive failed-login streak; reset to 0 on success or when the
            // streak decays. Locked accounts carry 0 here — the lock window owns
            // the state from that point.
            $table->unsignedSmallInteger('failed_login_attempts')->default(0)->after('password');
            // When set to a future time, the account is locked until it passes.
            // Null = not locked. Self-healing: no cron clears it.
            $table->timestamp('locked_until')->nullable()->after('failed_login_attempts');
            // Drives streak decay so isolated typos days apart don't accumulate.
            $table->timestamp('last_failed_login_at')->nullable()->after('locked_until');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['failed_login_attempts', 'locked_until', 'last_failed_login_at']);
        });
    }
};
