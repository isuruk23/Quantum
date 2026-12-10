<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('staff_leave', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('staff_id')->nullable()->index();
            $table->date('leave_date')->nullable();
            $table->enum('leave_type', ['Sick', 'Casual', 'Earned', 'Other'])->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->foreign('staff_id')->references('id')->on('staff')->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_leave');
    }
};