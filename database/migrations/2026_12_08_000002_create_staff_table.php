<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->increments('id');
            $table->string('staff_id', 20)->unique();
            $table->string('username', 50)->nullable()->unique();
            $table->string('password')->nullable();
            $table->enum('role', ['custom', 'admin', 'manager', 'teacher', 'accountant', 'receptionist'])->default('teacher')->index();
            $table->text('permissions')->nullable();
            $table->dateTime('last_login')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('email', 100)->nullable()->unique();
            $table->string('phone', 20)->nullable();
            $table->string('position', 100)->nullable();
            $table->date('hire_date')->nullable();
            $table->decimal('salary', 10, 2)->nullable();
            $table->enum('status', ['Active', 'Inactive'])->default('Active')->index();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};