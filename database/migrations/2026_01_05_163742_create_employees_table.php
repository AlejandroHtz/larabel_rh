<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('employee_number')->unique();
            $table->string('area');
            $table->string('position');
            $table->string('phone')->nullable();
            $table->date('hire_date');
            $table->integer('vacation_days')->default(0);
            $table->enum('sex', ['M', 'F'])->nullable();
            $table->string('coupon')->nullable();
            $table->foreignId('supervisor_id')->nullable()->constrained('users');
            $table->date('birth_date')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
