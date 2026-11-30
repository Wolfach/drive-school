<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // 1. Получаем ВСЕ активные записи пользователя (к разным инструкторам)
        $enrollments = Enrollment::with(['instructor'])
            ->where('user_id', $user->id)
            ->where('status', '!=', 'completed')
            ->get();

        // 2. Получаем список всех инструкторов (для формы новой записи)
        $instructors = User::where('role', 'instructor')->get(); 
        
        $selectedInstructorId = $request->query('instructor_id'); 

        // 3. Мои занятия (слоты, которые я забронировал)
        $mySchedules = Schedule::with(['instructor'])
            ->where('user_id', $user->id)
            ->orderBy('start_time', 'asc')
            ->get();

        // 4. Доступные слоты (свободные у инструкторов, к которым я записан)
        $myInstructorIds = $enrollments->pluck('instructor_id')->toArray();
        
        $availableSlots = Schedule::with('instructor')
            ->whereIn('instructor_id', $myInstructorIds)
            ->whereNull('user_id')
            ->where('start_time', '>', now())
            ->orderBy('start_time', 'asc')
            ->get();

        return view('dashboard.index', compact('enrollments', 'instructors', 'selectedInstructorId', 'mySchedules', 'availableSlots'));
    }

    // Запись на обучение (создание Enrollment)
    public function enroll(Request $request)
    {
        $request->validate([
            'instructor_id' => 'required|exists:users,id',
            'category' => 'required|string|in:A,B,C,D',
        ]);

        // Получаем инструктора из базы
        $instructor = User::findOrFail($request->instructor_id);

        // ЖЕСТКАЯ ПРОВЕРКА: Совпадает ли категория ученика с категорией инструктора?
        if ($instructor->category !== $request->category) {
            return back()->with('error', 'Этот инструктор не обучает на выбранную вами категорию. Выберите другого инструктора или другую категорию.');
        }

        // Проверяем, не записан ли он УЖЕ к этому инструктору
        $exists = Enrollment::where('user_id', Auth::id())
            ->where('instructor_id', $request->instructor_id)
            ->where('status', '!=', 'completed')
            ->exists();

        if ($exists) {
            return back()->with('error', 'Вы уже записаны к этому инструктору.');
        }

        Enrollment::create([
            'user_id' => Auth::id(),
            'instructor_id' => $request->instructor_id,
            'category' => $request->category,
            'status' => 'pending',
            'is_paid' => false,
        ]);

        return back()->with('success', 'Вы успешно записаны к новому инструктору! Ожидайте подтверждения и оплаты.');
    }

    public function pay(Enrollment $enrollment)
    {
        if ($enrollment->user_id !== Auth::id()) {
            abort(403);
        }

        $enrollment->update(['is_paid' => true, 'status' => 'active']);

        return back()->with('success', 'Оплата прошла успешно! Обучение началось.');
    }

    public function bookSlot(Request $request)
    {
        $request->validate(['schedule_id' => 'required|exists:schedules,id']);
        
        $slot = Schedule::findOrFail($request->schedule_id);
        
        if ($slot->user_id !== null) {
            return back()->with('error', 'Это время уже занято.');
        }

        $slot->update(['user_id' => Auth::id()]);

        return back()->with('success', 'Вы успешно записались на занятие!');
    }

    public function cancelSlot(Schedule $schedule)
    {
        if ($schedule->user_id !== Auth::id()) {
            abort(403, 'Вы не можете отменить чужое занятие.');
        }

        $schedule->update(['user_id' => null]);

        return back()->with('success', 'Запись на занятие отменена.');
    }
}