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
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('level_id')->constrained('school_levels')->onDelete('cascade');
            $table->foreignId('accreditation_id')->constrained('accreditations')->onDelete('cascade');
            $table->foreignId('location_id')->constrained('locations')->onDelete('cascade');
            $table->text('address');
            $table->text('description')->nullable();
            $table->decimal('tuition_fee_min', 15, 2)->nullable(); // Up to 999 Trillion
            $table->decimal('tuition_fee_max', 15, 2)->nullable();
            $table->decimal('rating', 3, 2)->nullable(); // 0.00 to 5.00
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('website')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};