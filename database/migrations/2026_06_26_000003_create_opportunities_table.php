<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->enum('type', ['job', 'training', 'volunteer', 'business']);
            $table->string('location_text')->nullable();
            $table->decimal('location_lat', 10, 7)->nullable();
            $table->decimal('location_lng', 10, 7)->nullable();
            $table->text('requirements')->nullable();
            $table->date('expiry_date')->nullable();
            $table->enum('status', ['active', 'expired', 'closed'])->default('active');
            $table->timestamps();

            $table->index('type');
            $table->index('status');
            $table->index('expiry_date');
            $table->index(['location_lat', 'location_lng']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opportunities');
    }
};
