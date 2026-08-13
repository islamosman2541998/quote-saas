<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('company_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->boolean('is_super_admin')->default(false)->after('password');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('is_super_admin');
            $table->string('preferred_locale', 2)->nullable()->after('status');
            $table->enum('preferred_theme', ['light', 'dark'])->nullable()->after('preferred_locale');
            $table->foreignId('created_by')->nullable()->after('preferred_theme')->constrained('users')->nullOnDelete();

            $table->index(['company_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropForeign(['created_by']);
            $table->dropColumn(['company_id', 'is_super_admin', 'status', 'preferred_locale', 'preferred_theme', 'created_by']);
        });
    }
};
