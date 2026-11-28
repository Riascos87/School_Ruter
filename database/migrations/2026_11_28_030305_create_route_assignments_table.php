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
    Schema::create('route_assignments', function (Blueprint $table) {
        $table->id();

        $table->foreignId('school_route_id')
            ->constrained('school_routes')
            ->cascadeOnDelete();

        $table->foreignId('student_id')
            ->constrained('users')
            ->cascadeOnDelete();

        $table->timestamps();

        $table->unique(['school_route_id', 'student_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('route_assignments');
    }
};
