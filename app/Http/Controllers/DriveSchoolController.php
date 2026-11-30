<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class DriveSchoolController extends Controller
{
    public function index()
    {
        $categories = [
            ['letter' => 'A', 'title' => 'Мотоциклы', 'desc' => 'Категория A, A1, M', 'slug' => 'a'],
            ['letter' => 'B', 'title' => 'Легковые авто', 'desc' => 'Категория B, BE', 'slug' => 'b'],
            ['letter' => 'C', 'title' => 'Грузовые авто', 'desc' => 'Категория C, CE', 'slug' => 'c'],
            ['letter' => 'D', 'title' => 'Автобусы', 'desc' => 'Категория D, DE', 'slug' => 'd'],
        ];

        // Берем инструкторов из БД!
        $instructors = User::where('role', 'instructor')->get();

        return view('drive-school', compact('categories', 'instructors'));
    }
}