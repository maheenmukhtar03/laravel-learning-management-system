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
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_id', 50)->nullable()->unique()->after('id');
            $table->string('username')->nullable();
            $table->string('image')->nullable();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('name_alias')->nullable();
            $table->string('known_as')->nullable();
            $table->string('title_id', 50)->nullable();
            $table->string('father_name')->nullable();
            $table->string('gender', 20)->nullable();
            $table->string('birth_date', 30)->nullable();
            $table->string('marital_status', 30)->nullable();
            $table->string('religion', 50)->nullable();
            $table->string('cnic', 30)->nullable();
            $table->string('education')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('primary_contact_phone', 30)->nullable();
            $table->text('address')->nullable();
            $table->date('joining_date')->nullable();
            $table->date('confirmation_date')->nullable();
            $table->date('last_working_date')->nullable();
            $table->dateTime('original_hire_date_time')->nullable();
            $table->string('person_details_valid_to', 30)->nullable();
            $table->string('employment_type', 50)->nullable();
            $table->string('worker_status', 30)->nullable();
            $table->string('worker_type', 30)->nullable();
            $table->string('is_disabled', 10)->nullable();
            $table->string('position')->nullable();
            $table->string('job')->nullable();
            $table->string('job_type')->nullable();
            $table->string('grade', 50)->nullable();
            $table->string('region')->nullable();
            $table->string('business_unit')->nullable();
            $table->foreignId('business_unit_id')->nullable()->constrained('business_units')->nullOnDelete();
            $table->string('department')->nullable();
            $table->string('department_code', 50)->nullable()->index();
            $table->string('location')->nullable();
            $table->string('unit')->nullable();
            $table->string('city')->nullable();
            $table->string('office_location')->nullable();
            $table->string('reporting_manager_id', 50)->nullable()->index();
            $table->string('reporting_manager_name')->nullable();
        });

        Schema::create('users_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('dimension_display_value')->nullable();
            $table->string('ethnic_origin_id', 50)->nullable();
            $table->string('birth_date', 30)->nullable();
            $table->string('address_state')->nullable();
            $table->string('address_city')->nullable();
            $table->string('address_street')->nullable();
            $table->string('address_country_region_id', 20)->nullable();
            $table->string('address_country_region_iso_code', 10)->nullable();
            $table->string('is_fulltime_student', 10)->nullable();
            $table->string('marital_status', 30)->nullable();
            $table->string('education')->nullable();
            $table->string('summary_valid_from', 30)->nullable();
            $table->string('office_location')->nullable();
            $table->string('worker_type', 30)->nullable();
            $table->string('idsebs_code', 50)->nullable();
            $table->string('ids_bar_code_number_seq', 50)->nullable();
            $table->string('primary_contact_phone', 30)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users_detail');

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('business_unit_id');
            $table->dropColumn(['employee_id', 'username', 'image', 'first_name', 'middle_name', 'last_name', 'name_alias', 'known_as', 'title_id', 'father_name', 'gender', 'birth_date', 'marital_status', 'religion', 'cnic', 'education', 'phone', 'primary_contact_phone', 'address', 'joining_date', 'confirmation_date', 'last_working_date', 'original_hire_date_time', 'person_details_valid_to', 'employment_type', 'worker_status', 'worker_type', 'is_disabled', 'position', 'job', 'job_type', 'grade', 'region', 'business_unit', 'department', 'department_code', 'location', 'unit', 'city', 'office_location', 'reporting_manager_id', 'reporting_manager_name']);
        });
    }
};
