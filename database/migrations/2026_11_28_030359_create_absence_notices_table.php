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
    Schema::create('absence_notices', function (Blueprint $table) {
        $table->id();

        $table->foreignId('school_route_id')
            ->constrained('school_routes')
            ->cascadeOnDelete();

        $table->foreignId('student_id')
            ->constrained('users')
            ->cascadeOnDelete();

        $table->foreignId('guardian_id')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();

        $table->date('absence_date');
        $table->text('reason');
        $table->enum('status', ['pending', 'confirmed', 'rejected'])
            ->default('pending');

        $table->foreignId('resolved_by')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();

        $table->timestamps();

        $table->unique([
            'school_route_id',
            'student_id',
            'absence_date',
        ]);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absence_notices');
    }
};
