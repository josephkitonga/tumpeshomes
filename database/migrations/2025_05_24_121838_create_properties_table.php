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
            $table->string('title');
            $table->text('description');
            $table->string('slug')->unique();

            // Location & Type
            $table->foreignId('property_type_id')->constrained()->onDelete('cascade');
            $table->foreignId('location_id')->constrained()->onDelete('cascade');
            $table->string('address');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();

            // Pricing
            $table->decimal('monthly_rent', 12, 2);
            $table->decimal('deposit', 12, 2)->nullable();
            $table->decimal('service_charge', 10, 2)->nullable();
            $table->string('currency', 3)->default('KSH');

            // Property Details
            $table->integer('bedrooms')->default(0);
            $table->integer('bathrooms')->default(0);
            $table->decimal('area_sqft', 8, 2)->nullable();
            $table->string('furnished_status')->default('unfurnished'); // furnished, semi-furnished, unfurnished
            $table->integer('floor_number')->nullable();
            $table->integer('total_floors')->nullable();
            $table->year('year_built')->nullable();

            // Availability & Status
            $table->enum('status', ['available', 'rented', 'maintenance', 'draft'])->default('draft');
            $table->date('available_from')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_negotiable')->default(false);

            // Owner/Agent Information
            $table->string('contact_name');
            $table->string('contact_phone');
            $table->string('contact_email')->nullable();
            $table->enum('contact_type', ['owner', 'agent'])->default('owner');

            // SEO & Meta
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->json('meta_keywords')->nullable();

            // Analytics
            $table->integer('views_count')->default(0);
            $table->timestamp('last_viewed_at')->nullable();

            // Management
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();

            // Indexes for performance
            $table->index(['status', 'is_featured']);
            $table->index(['property_type_id', 'location_id']);
            $table->index(['monthly_rent', 'status']);
            $table->index(['bedrooms', 'bathrooms']);
            // Note: SQLite doesn't support fulltext indexes, use regular indexes instead
            $table->index(['title']);
            $table->index(['address']);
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
