<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('organizers', function (Blueprint $table) {
            $table->id();
            $table->string('tax_code', 16)->unique();
            $table->string('vat_number', 11)->nullable();
            $table->string('legal_name');
            $table->string('registered_address')->nullable();
            $table->unsignedBigInteger('relai_organization_id')->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamps();
        });

        DB::statement("ALTER TABLE organizers ADD CONSTRAINT organizers_tax_code_check
            CHECK (tax_code ~ '^([A-Z0-9]{16}|[0-9]{11})$')");
        DB::statement("ALTER TABLE organizers ADD CONSTRAINT organizers_vat_check
            CHECK (vat_number IS NULL OR vat_number ~ '^[0-9]{11}$')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizers');
    }
};
