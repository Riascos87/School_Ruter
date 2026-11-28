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
    Schema::table('users', function (Blueprint $table) {
        $table->string('last_name', 60)->after('name');
        $table->enum('document_type', ['cc', 'ti', 'ce', 'pasaporte', 'rc']);
        $table->string('document', 10)->unique();
        $table->enum('role', [
            'administrator',
            'guardian',
            'driver',
            'monitor',
            'student',
        ])->default('guardian');
        $table->enum('status', ['active', 'pending', 'rejected'])->default('active');
        $table->string('address', 250);
        $table->unsignedTinyInteger('age');
        $table->string('phone', 10);
        $table->foreignId('guardian_id')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropForeign(['guardian_id']);
        $table->dropUnique(['document']);
        $table->dropColumn([
            'last_name',
            'document_type',
            'document',
            'role',
            'status',
            'address',
            'age',
            'phone',
            'guardian_id',
        ]);
    });
}
};
