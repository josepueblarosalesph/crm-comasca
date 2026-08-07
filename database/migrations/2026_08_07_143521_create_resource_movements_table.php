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
        Schema::create('resource_movements', function (Blueprint $table) {
            $table->id();
            $table->string('resource_type');
            $table->string('resource_code');
            $table->string('resource_name');
            $table->string('previous_cost_center')->nullable();
            $table->string('new_cost_center')->nullable();
            $table->timestamp('moved_at');
            $table->timestamps();

            $table->index(['moved_at', 'resource_type']);
            $table->index('resource_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resource_movements');
    }
};
