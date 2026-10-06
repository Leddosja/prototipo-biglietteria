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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id')->constrained()->restrictOnDelete();
            $table->foreignId('venue_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('relai_event_id')->nullable();
            $table->string('title', 40);
            $table->char('activity_nature', 1);
            $table->string('genre_code', 2);
            $table->timestampTz('starts_at');
            $table->unsignedInteger('capacity');
            $table->string('status', 20)->default('draft');
            $table->timestamps();
        });

        DB::statement("ALTER TABLE events ADD CONSTRAINT events_nature_check CHECK (activity_nature IN ('S', 'I'))");
        DB::statement('ALTER TABLE events ADD CONSTRAINT events_capacity_check CHECK (capacity > 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
