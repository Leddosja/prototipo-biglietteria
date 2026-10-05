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
        Schema::create('venues', function (Blueprint $table) {
            $table->id();
            $table->string('siae_local_code', 13)->nullable()->unique();
            $table->string('name');
            $table->string('address')->nullable();
            $table->string('municipality');
            $table->string('province', 2);
            $table->unsignedBigInteger('relai_store_id')->nullable();
            $table->timestamps();
        });

        DB::statement("ALTER TABLE venues ADD CONSTRAINT venues_siae_code_check
            CHECK (siae_local_code IS NULL OR siae_local_code ~ '^[0-9]{13}$')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venues');
    }
};
