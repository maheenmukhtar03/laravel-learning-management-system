<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Reconstructed from the application code (models, controllers and queries).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('trainer')->nullable();
            $table->string('selectedColor', 20)->nullable();
            $table->string('file')->nullable();
            $table->text('details')->nullable();
            $table->string('region')->nullable();
            $table->string('type')->nullable();
            $table->string('unit')->nullable();
            $table->string('mode_of_session')->nullable();
            $table->string('audience')->nullable();
            $table->unsignedInteger('max_nomination')->nullable();
            $table->unsignedInteger('expected_nomination')->nullable();
            $table->decimal('estimated_budget', 12, 2)->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('event_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('name');
            $table->string('file')->nullable();
            $table->dateTime('start_date_time');
            $table->string('duration', 50)->nullable();
            $table->string('location')->nullable();
            $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->string('trainer')->nullable();
            $table->boolean('days_exist')->default(false);
            $table->string('zoom_meeting_id', 50)->nullable();
            $table->text('zoom_join_url')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('event_session_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_session_id')->constrained('event_sessions')->cascadeOnDelete();
            $table->string('name');
            $table->dateTime('start_date_time');
            $table->string('duration', 50)->nullable();
            $table->string('location')->nullable();
            $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->string('zoom_meeting_id', 50)->nullable();
            $table->text('zoom_join_url')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_session_id')->constrained('event_sessions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('required')->default(false);
            $table->boolean('is_present')->default(false);
            $table->text('outlook_token')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->unique(['event_session_id', 'user_id']);
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participant_id')->constrained('participants')->cascadeOnDelete();
            $table->foreignId('event_session_id')->constrained('event_sessions')->cascadeOnDelete();
            $table->foreignId('event_session_day_id')->nullable()->constrained('event_session_days')->cascadeOnDelete();
            $table->boolean('is_present')->default(false);
            $table->string('remarks')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('event_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('file');
            $table->string('original_file')->nullable();
            $table->boolean('user_visible')->default(false);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('outlook_calendar_sync_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participant_id')->nullable()->constrained('participants')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('event_id')->nullable();
            $table->unsignedBigInteger('event_session_id')->nullable();
            $table->unsignedBigInteger('event_session_day_id')->nullable();
            $table->string('outlook_event_id')->nullable();
            $table->boolean('is_sync')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outlook_calendar_sync_logs');
        Schema::dropIfExists('event_documents');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('participants');
        Schema::dropIfExists('event_session_days');
        Schema::dropIfExists('event_sessions');
        Schema::dropIfExists('events');
    }
};
