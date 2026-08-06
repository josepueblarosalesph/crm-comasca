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
        Schema::create('personnel_projections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cost_center_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['Alta', 'Baja']);
            $table->string('role');
            $table->unsignedInteger('quantity');
            $table->date('effective_date');
            $table->string('reason')->nullable();
            $table->timestamps();
            $table->index(['cost_center_id', 'effective_date'], 'idx_projections_center_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnel_projections');
    }
};
