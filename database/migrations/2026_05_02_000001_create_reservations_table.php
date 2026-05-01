<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('reference', 16)->unique();
            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedTinyInteger('guests')->default(1);
            $table->decimal('total_amount', 12, 2);
            $table->string('currency', 3)->default('KES');
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
            $table->text('guest_message')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['property_id', 'check_in']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
