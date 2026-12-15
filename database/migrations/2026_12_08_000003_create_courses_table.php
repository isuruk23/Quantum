<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->increments('id');
            $table->string('course_code', 20)->unique();
            $table->string('course_name', 100);
            $table->string('course_approval_no');
            $table->unsignedInteger('duration_value')->nullable();
            $table->enum('duration_unit', ['Days', 'Months', 'Years'])->default('Months');
            $table->decimal('total_fee', 10, 2)->nullable();
            $table->decimal('registration_fee', 10, 2)->default(0);
            $table->enum('payment_plan_type', ['Full', 'Auto', 'Custom'])->default('Full');
            $table->unsignedInteger('installment_count')->default(1);
            $table->text('description')->nullable();
            $table->enum('status', ['Active', 'Inactive'])->default('Active')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};