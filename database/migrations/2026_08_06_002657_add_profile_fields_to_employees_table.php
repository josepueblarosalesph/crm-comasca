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
        Schema::table('employees', function (Blueprint $table) {
            $table->string('rut')->nullable()->unique();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->date('started_at')->nullable();
            $table->string('contract_type')->default('Plazo indefinido');
            $table->index(['status', 'cost_center_id'], 'idx_employees_status_center');
        });

        // SQLite requires a table rebuild to alter the foreign key column safely.
        Schema::disableForeignKeyConstraints();
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['cost_center_id']);
            $table->foreignId('cost_center_id')->nullable()->change();
            $table->foreign('cost_center_id')->references('id')->on('cost_centers')->nullOnDelete();
        });
        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropIndex('idx_employees_status_center');
            $table->dropColumn(['rut', 'phone', 'email', 'started_at', 'contract_type']);
        });
    }
};
