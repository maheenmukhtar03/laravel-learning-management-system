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
        Schema::create('goal_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('goal_objectives', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->date('start_date');
            $table->date('end_date');
            $table->foreignId('goal_status_id')->nullable()->constrained('goal_statuses')->nullOnDelete();
            $table->text('hod_feedback')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('goal_objective_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('goal_objective_id')->constrained('goal_objectives')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('goal_objective_id')->constrained('goal_objectives')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->char('type', 1)->comment('f = functional objectives and goals, b = behavioural competence');
            $table->decimal('weightage', 5, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('goal_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('goal_objective_id')->constrained('goal_objectives')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('goal_feedbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('goal_approval_id')->constrained('goal_approvals')->cascadeOnDelete();
            $table->foreignId('goal_id')->nullable()->constrained('goals')->cascadeOnDelete();
            $table->text('employee_feedback')->nullable();
            $table->text('hod_feedback')->nullable();
            $table->timestamps();
        });

        Schema::create('mid_year_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedTinyInteger('review_status_id')->default(1)->comment('1 employee, 2 manager, 3 HOD, 4 HR submitted');
            $table->text('hod_final_assessment')->nullable();
            $table->timestamps();
        });

        Schema::create('mid_year_feedbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mid_year_review_id')->constrained('mid_year_reviews')->cascadeOnDelete();
            $table->foreignId('goal_id')->constrained('goals')->cascadeOnDelete();
            $table->text('self_assessment')->nullable();
            $table->text('manager_feedback')->nullable();
            $table->timestamps();
        });

        Schema::create('final_year_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedTinyInteger('review_status_id')->default(1)->comment('1 employee, 2 manager, 3 HOD, 4 HR submitted');
            $table->text('hod_final_assessment')->nullable();
            $table->timestamps();
        });

        Schema::create('final_year_feedbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('final_year_review_id')->constrained('final_year_reviews')->cascadeOnDelete();
            $table->foreignId('goal_id')->constrained('goals')->cascadeOnDelete();
            $table->unsignedTinyInteger('self_rating')->nullable();
            $table->text('self_assessment')->nullable();
            $table->unsignedTinyInteger('manager_rating')->nullable();
            $table->text('manager_feedback')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('final_year_feedbacks');
        Schema::dropIfExists('final_year_reviews');
        Schema::dropIfExists('mid_year_feedbacks');
        Schema::dropIfExists('mid_year_reviews');
        Schema::dropIfExists('goal_feedbacks');
        Schema::dropIfExists('goal_approvals');
        Schema::dropIfExists('goals');
        Schema::dropIfExists('goal_objective_users');
        Schema::dropIfExists('goal_objectives');
        Schema::dropIfExists('goal_statuses');
    }
};
