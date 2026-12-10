<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('attendance', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('enrollment_id')->nullable()->index();
            $table->date('attendance_date')->nullable()->index();
            $table->enum('status', ['Present', 'Absent', 'Leave'])->default('Present');
            $table->text('remarks')->nullable();
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();
            $table->timestamps();

            $table->foreign('enrollment_id')->references('id')->on('enrollments')->nullOnDelete()->cascadeOnUpdate();
            $table->unique(['enrollment_id', 'attendance_date'], 'attendance_enrollment_date_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance');
    }
};