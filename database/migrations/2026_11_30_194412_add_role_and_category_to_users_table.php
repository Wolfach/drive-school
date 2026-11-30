<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Проверяем, есть ли колонка role. Если нет — добавляем.
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('student');
            }
            
            // Проверяем, есть ли колонка category. Если нет — добавляем.
            if (!Schema::hasColumn('users', 'category')) {
                $table->string('category')->nullable();
            }
            
            // Проверяем, есть ли колонка car_img. Если нет — добавляем.
            if (!Schema::hasColumn('users', 'car_img')) {
                $table->string('car_img')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // При откате удаляем только те колонки, которые есть
            $columnsToDrop = [];
            if (Schema::hasColumn('users', 'role')) $columnsToDrop[] = 'role';
            if (Schema::hasColumn('users', 'category')) $columnsToDrop[] = 'category';
            if (Schema::hasColumn('users', 'car_img')) $columnsToDrop[] = 'car_img';
            
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};