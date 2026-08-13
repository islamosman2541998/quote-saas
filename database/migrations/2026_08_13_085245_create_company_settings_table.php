<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->unique()->constrained()->cascadeOnDelete();

            // Company Information
            $table->string('logo_path')->nullable();
            $table->string('email')->nullable();
            $table->string('mobile')->nullable();
            $table->string('address')->nullable();
            $table->string('tax_card_number')->nullable();
            $table->string('tax_registration_number')->nullable();

            // Stamp & Signature
            $table->string('stamp_path')->nullable();
            $table->string('stamp_label')->nullable();
            $table->string('signature_path')->nullable();
            $table->string('signature_label')->nullable();

            // Quotation defaults
            $table->text('default_terms_and_conditions')->nullable();
            $table->boolean('tax_enabled')->default(false);
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->string('default_currency', 10)->default('EGP');
            // FK added once quotation_templates exists (see Phase 7 migration).
            $table->unsignedBigInteger('default_quotation_template_id')->nullable();

            // Localization & appearance
            $table->enum('default_locale', ['ar', 'en'])->default('ar');
            $table->enum('theme_default', ['light', 'dark'])->default('light');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_settings');
    }
};
