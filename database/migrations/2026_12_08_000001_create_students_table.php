<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->increments('id');
            $table->string('student_id', 20)->unique();
            $table->string('profile_photo', 20)->nullable()
                ->comment('Stores the filename of the student\'s profile photo');
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('father_name', 100)->nullable();
            $table->string('mother_name', 100)->nullable();
            $table->string('email', 100)->nullable()->index();
            $table->string('phone', 20)->nullable();
            $table->string('emergency_contact', 20)->nullable();
            $table->string('next_of_kin_name', 100)->nullable();
            $table->string('next_of_kin_relationship', 50)->nullable();
            $table->text('next_of_kin_address')->nullable();
            $table->string('next_of_kin_phone', 20)->nullable();
            $table->string('nic_passport', 50)->nullable();
            $table->string('cdc_no', 50)->nullable();
            $table->string('passport_no', 50)->nullable();
            $table->enum('civil_status', ['Single', 'Married', 'Divorced', 'Widowed', 'Separated'])->nullable();
            $table->text('remarks')->nullable();
            $table->string('qualification', 100)->nullable();
            $table->text('previous_experience')->nullable();
            $table->text('address')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['Male', 'Female', 'Other'])->nullable();
            $table->string('nationality', 50)->nullable();
            $table->string('photo')->nullable();
            $table->date('registration_date')->nullable();
            $table->enum('status', ['Active', 'Inactive', 'Completed'])->default('Active')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};