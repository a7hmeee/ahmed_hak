<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('category');
            $table->decimal('location_lat', 10, 7);
            $table->decimal('location_lng', 10, 7);
            $table->string('contact_phone', 20)->nullable();
            $table->enum('availability_status', ['active', 'inactive', 'busy'])->default('active');
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->timestamps();

            $table->index('category');
            $table->index('availability_status');
            $table->index('verification_status');
            $table->index(['location_lat', 'location_lng']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
