<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('member')->after('email')->index();
            $table->string('phone', 30)->nullable()->after('role');
            $table->string('membership_number', 20)->nullable()->unique()->after('phone');
            $table->string('telegram_chat_id', 30)->nullable()->unique();
            $table->string('telegram_link_code', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'membership_number', 'telegram_chat_id', 'telegram_link_code']);
        });
    }
};
