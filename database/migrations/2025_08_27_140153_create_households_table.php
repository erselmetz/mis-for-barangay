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
        Schema::create('households', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('household_no')->unique(); // Household identifier (like HH-001)
            $table->string('address'); // Full address
            $table->unsignedBigInteger('head_id')->nullable(); // Link to resident as head of household
            $table->integer('total_members')->default(0); // Count of residents
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('households');
    }
};
