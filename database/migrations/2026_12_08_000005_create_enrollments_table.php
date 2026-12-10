<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('student_id')->nullable()->index();
            $table->unsignedInteger('batch_id')->nullable()->index();
            $table->date('enrollment_date')->nullable();
            $table->decimal('course_fee', 10, 2)->nullable();
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('net_fee', 10, 2)->nullable();
            $table->enum('status', ['Active', 'Completed', 'Dropped'])->default('Active')->index();
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('students')->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('batch_id')->references('id')->on('batches')->nullOnDelete()->cascadeOnUpdate();
            $table->unique(['student_id', 'batch_id'], 'enrollments_student_batch_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};