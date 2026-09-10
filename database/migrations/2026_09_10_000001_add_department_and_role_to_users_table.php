<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('department_id')->nullable()->after('id')->constrained('departments')->nullOnDelete();
            $table->enum('role', ['superadmin', 'admin', 'dinas', 'operator', 'pimpinan', 'auditor'])->default('dinas')->after('password');
            $table->string('phone', 30)->nullable()->after('role');
            $table->string('telegram_chat_id', 50)->nullable()->after('phone');
            $table->boolean('is_active')->default(true)->after('telegram_chat_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn(['department_id', 'role', 'phone', 'telegram_chat_id', 'is_active']);
        });
    }
};
