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
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Ученик
            $table->foreignId('instructor_id')->constrained('users')->onDelete('cascade'); // Инструктор
            $table->string('category'); // Категория (A, B, C, D)
            $table->string('status')->default('pending'); // pending, active, completed
            $table->boolean('is_paid')->default(false); // Оплачено или нет
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
