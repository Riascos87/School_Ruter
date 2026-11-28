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
    Schema::create('school_routes', function (Blueprint $table) {
        $table->id();
        $table->string('name', 80);
        $table->enum('direction', ['outbound', 'return']);

        $table->string('institution', 120);
        $table->string('destination', 200);
        $table->text('itinerary');

        $table->foreignId('driver_id')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();

        $table->foreignId('monitor_id')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();

        $table->timestamps();

        $table->unique(['driver_id', 'direction']);
        $table->unique(['monitor_id', 'direction']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_routes');
    }
};
