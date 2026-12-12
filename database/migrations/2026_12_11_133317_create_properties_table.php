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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_type_id')
                ->constrained('property_types')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('title', 180);
            $table->string('slug', 200)->unique();
            $table->string('listing_type', 20)->index(); // ex: sale, rent
            $table->string('status', 20)->default('available')->index(); // ex: available, reserved, sold, rented

            $table->decimal('price', 12, 2)->index();
            $table->string('city', 120)->index();
            $table->string('neighborhood', 120)->nullable();
            $table->string('address', 255)->nullable();

            $table->unsignedTinyInteger('bedrooms')->default(0);
            $table->unsignedTinyInteger('bathrooms')->default(0);
            $table->unsignedTinyInteger('parking_spaces')->default(0);
            $table->decimal('area_sqm', 8, 2)->nullable();

            $table->text('description')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
