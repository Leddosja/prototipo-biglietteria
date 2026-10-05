<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('fiscal_code_values', function (Blueprint $table) {
            $table->id();
            $table->string('code_set', 30);
            $table->string('code', 3);
            $table->string('label');
            $table->string('source_reference');
            $table->timestamps();

            $table->unique(['code_set', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fiscal_code_values');
    }
};
