<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('enrollment_id')->nullable()->index();
            $table->string('profile_photo')->nullable();
            $table->unsignedInteger('student_id')->nullable()->index();
            $table->string('student_name', 100)->nullable();
            $table->string('course_name', 100)->nullable();
            $table->string('certificate_no', 50)->unique();
            $table->date('issue_date')->nullable();
            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();
            $table->date('completion_date')->nullable();
            $table->string('grade', 10)->nullable();
            $table->decimal('final_marks', 5, 2)->nullable();
            $table->string('issued_by', 100)->nullable();
            $table->text('certificate_text')->nullable();
            $table->string('qr_code')->nullable();
            $table->boolean('uploaded_to_website')->default(false);
            $table->date('upload_date')->nullable();
            $table->timestamps();

            $table->foreign('enrollment_id')->references('id')->on('enrollments')->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('student_id')->references('id')->on('students')->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};