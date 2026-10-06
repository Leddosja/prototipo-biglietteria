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
        Schema::create('price_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->restrictOnDelete();
            $table->foreignId('place_order_id')->constrained()->restrictOnDelete();
            $table->string('title_type_code', 2);
            $table->string('price_label');
            $table->bigInteger('activity_amount_cents');
            $table->bigInteger('presale_amount_cents')->default(0);
            $table->unsignedSmallInteger('vat_rate_basis_points')->default(2200);
            $table->string('reduction_reason', 30)->nullable();
            $table->timestamps();
        });

        DB::statement('ALTER TABLE price_rules ADD CONSTRAINT price_rules_amounts_check
            CHECK (activity_amount_cents >= 0 AND presale_amount_cents >= 0)');
        DB::statement('ALTER TABLE price_rules ADD CONSTRAINT price_rules_vat_check
            CHECK (vat_rate_basis_points <= 10000)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_rules');
    }
};
