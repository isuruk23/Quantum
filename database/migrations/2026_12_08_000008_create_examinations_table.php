<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('examinations', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('batch_id')->nullable()->index();
            $table->string('exam_name', 100)->nullable();
            $table->date('exam_date')->nullable();
            $table->decimal('max_marks', 5, 2)->nullable();
            $table->timestamps();

            $table->foreign('batch_id')->references('id')->on('batches')->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examinations');
    }
};