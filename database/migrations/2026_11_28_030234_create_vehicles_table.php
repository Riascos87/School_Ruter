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
    Schema::create('vehicles', function (Blueprint $table) {
        $table->id();
        $table->foreignId('driver_id')
            ->unique()
            ->constrained('users')
            ->cascadeOnDelete();

        $table->string('plate', 12)->unique();
        $table->string('model', 40);
        $table->string('color', 40);
        $table->string('engine_number', 60)->unique();
        $table->string('chassis_number', 60)->unique();
        $table->text('description')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
