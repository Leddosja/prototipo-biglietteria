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
        Schema::create('place_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->restrictOnDelete();
            $table->string('official_code', 2);
            $table->string('label');
            $table->unsignedInteger('capacity');
            $table->timestamps();

            $table->unique(['event_id', 'official_code']);
        });

        DB::statement('ALTER TABLE place_orders ADD CONSTRAINT place_orders_capacity_check CHECK (capacity > 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('place_orders');
    }
};
