<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('families', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('household_id');      // Link to household
            $table->string('family_no')->unique();           // Family code e.g. FAM-001
            $table->unsignedBigInteger('head_id')->nullable(); // Head of family (resident)
            $table->integer('total_members')->default(0);    // Members in family
            $table->timestamps();

            // Foreign keys
            $table->foreign('household_id')->references('id')->on('households')->onDelete('cascade');
            $table->foreign('head_id')->references('id')->on('residents')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('families');
    }
};
