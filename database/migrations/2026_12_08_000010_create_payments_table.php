<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('enrollment_id')->nullable()->index();
            $table->date('payment_date')->nullable();
            $table->date('due_date')->nullable();
            $table->enum('payment_status', ['Paid', 'Pending', 'Overdue'])->default('Paid')->index();
            $table->decimal('amount', 10, 2)->nullable();
            $table->enum('payment_type', ['Registration', 'Full', 'Installment', 'CreditNote'])->default('Installment');
            $table->unsignedInteger('installment_no')->nullable();
            $table->string('receipt_no', 50)->nullable()->unique();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->foreign('enrollment_id')->references('id')->on('enrollments')->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};