<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->dateTime('event_date');
            $table->string('location_text')->nullable();
            $table->decimal('location_lat', 10, 7);
            $table->decimal('location_lng', 10, 7);
            $table->unsignedInteger('max_attendees')->nullable();
            $table->enum('status', ['scheduled', 'ongoing', 'finished', 'cancelled'])->default('scheduled');
            $table->timestamps();

            $table->index('event_date');
            $table->index('status');
            $table->index(['location_lat', 'location_lng']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
