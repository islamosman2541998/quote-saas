<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotation_templates', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('thumbnail_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Now that quotation_templates exists, complete the forward reference
        // left in company_settings (Phase 4) for the company's chosen default.
        Schema::table('company_settings', function (Blueprint $table) {
            $table->foreign('default_quotation_template_id')
                ->references('id')->on('quotation_templates')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('company_settings', function (Blueprint $table) {
            $table->dropForeign(['default_quotation_template_id']);
        });

        Schema::dropIfExists('quotation_templates');
    }
};
