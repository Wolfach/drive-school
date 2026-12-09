<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Enrollment;
use App\Models\Schedule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Проверка прав администратора
    private function checkAdmin()
    {
        if (Auth::user()->email !== 'wolfach1@gmail.com') {
            abort(403, 'Доступ только для администратора.');
        }
    }

    // Главная страница админки
    public function index()
    {
        $this->checkAdmin();
        
        $instructors = User::where('role', 'instructor')->get();
        $enrollments = Enrollment::with(['user', 'instructor'])->get();
        
        // Получаем все слоты (и занятые, и свободные) для отображения в админке
        $schedules = Schedule::with(['instructor', 'user'])->orderBy('start_time', 'desc')->get();

        return view('admin.index', compact('instructors', 'enrollments', 'schedules'));
    }

    // Создание инструктора
    public function createInstructor(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'category' => 'required|string|in:A,B,C,D',
            'car_img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string', 
        ], [
            'email.unique' => 'Этот email уже занят другим пользователем.',
            'car_img.image' => 'Файл должен быть изображением.',
        ]);

        $carImgPath = null;
        if ($request->hasFile('car_img')) {
            $file = $request->file('car_img');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $carImgPath = 'images/' . $filename;
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'instructor',
            'category' => $request->category,
            'car_img' => $carImgPath,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Инструктор успешно добавлен!');
    }

    // Создание свободного слота времени (доступное для записи)
    public function createSlot(Request $request)
{
    $this->checkAdmin();

    $request->validate([
        'instructor_id' => 'required|exists:users,id',
        'start_time' => 'required|date',
        'end_time' => 'required|date|after:start_time',
        'topic' => 'required|string',
    ]);

    // Создаем слот (enrollment_id не передаем, он теперь nullable)
    Schedule::create([
        'instructor_id' => $request->instructor_id,
        'user_id' => null, // Слот свободен
        'start_time' => $request->start_time,
        'end_time' => $request->end_time,
        'topic' => $request->topic,
    ]);

    return back()->with('success', 'Свободное время добавлено!');
}

    public function addSchedule(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'enrollment_id' => 'required|exists:enrollments,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'topic' => 'required|string',
        ]);

        $enrollment = Enrollment::findOrFail($request->enrollment_id);

        Schedule::create([
            'instructor_id' => $enrollment->instructor_id,
            'user_id' => $enrollment->user_id, // Сразу назначаем ученика
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'topic' => $request->topic,
        ]);

        return back()->with('success', 'Занятие успешно назначено ученику!');
    }
}