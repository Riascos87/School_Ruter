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
    Schema::create('transport_requests', function (Blueprint $table) {
        $table->id();

        $table->foreignId('requester_id')
            ->constrained('users')
            ->cascadeOnDelete();

        $table->enum('type', [
            'driver_route',
            'driver_monitor',
            'monitor_route',
            'monitor_driver',
            'student_route',
        ]);

        $table->json('details')->nullable();
        $table->enum('status', ['pending', 'approved', 'rejected'])
            ->default('pending');

        $table->foreignId('reviewed_by')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();

        $table->text('review_note')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transport_requests');
    }
};
