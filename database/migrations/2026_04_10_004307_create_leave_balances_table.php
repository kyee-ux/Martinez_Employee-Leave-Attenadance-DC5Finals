<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->integer('year');
            $table->decimal('annual_leave', 5, 1)->default(12);
            $table->decimal('sick_leave', 5, 1)->default(10);
            $table->decimal('personal_leave', 5, 1)->default(3);
            $table->decimal('used_annual', 5, 1)->default(0);
            $table->decimal('used_sick', 5, 1)->default(0);
            $table->decimal('used_personal', 5, 1)->default(0);
            $table->timestamps();
            
            $table->unique(['employee_id', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_balances');
    }
};