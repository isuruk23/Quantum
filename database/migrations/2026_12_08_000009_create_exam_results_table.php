<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('exam_results', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('exam_id')->nullable()->index();
            $table->unsignedInteger('enrollment_id')->nullable()->index();
            $table->decimal('marks_obtained', 5, 2)->nullable();
            $table->string('grade', 5)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->foreign('exam_id')->references('id')->on('examinations')->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('enrollment_id')->references('id')->on('enrollments')->nullOnDelete()->cascadeOnUpdate();
            $table->unique(['exam_id', 'enrollment_id'], 'exam_result_exam_enrollment_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_results');
    }
};