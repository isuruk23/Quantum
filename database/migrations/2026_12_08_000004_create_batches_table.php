<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('batches', function (Blueprint $table) {
            $table->increments('id');
            $table->string('batch_code', 20)->unique();
            $table->unsignedInteger('course_id')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->text('class_schedule')->nullable();
            $table->unsignedInteger('max_students')->nullable();
            $table->enum('status', ['Active', 'Inactive', 'Completed'])->default('Active')->index();
            $table->timestamps();

            $table->foreign('course_id')->references('id')->on('courses')->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};