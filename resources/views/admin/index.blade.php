<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - DriveSchool</title>
    <link rel="stylesheet" href="{{ asset('css/drive-school.css') }}">
    <style>
        .admin-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            max-width: 1100px;
            margin: 0 auto;
        }
        @media (max-width: 768px) {
            .admin-grid { grid-template-columns: 1fr; }
        }
        .admin-card {
            background-color: var(--card-bg, #f4f1ec);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .admin-card h2 {
            font-family: 'Noto Serif JP', serif;
            color: var(--main-red, #8a1717);
            text-align: center;
            margin-top: 0;
            border-bottom: 2px solid var(--main-red, #8a1717);
            padding-bottom: 10px;
        }
        .admin-card label {
            color: var(--main-red, #8a1717);
            font-weight: bold;
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
        }
        .admin-card input, .admin-card select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            background: #fff;
            font-family: 'Roboto', sans-serif;
        }
        .admin-btn {
            background-color: var(--main-red, #8a1717);
            color: #fff;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 25px;
            transition: 0.3s;
        }
        .admin-btn:hover { background-color: #a31c1c; }
        
        .table-wrap { overflow-x: auto; margin-top: 15px; }
        .admin-table { width: 100%; border-collapse: collapse; font-size: 14px; background: #fff; border-radius: 5px; overflow: hidden; }
        .admin-table th, .admin-table td { padding: 10px; text-align: left; border-bottom: 1px solid #eee; }
        .admin-table th { background: var(--main-red, #8a1717); color: #fff; }
    </style>
</head>
<body style="background-image: url('{{ asset('images/bg-japan.png') }}') !important; background-size: cover !important; background-attachment: fixed !important;">

<div class="page-wrapper" style="min-height: 100vh; display: flex; flex-direction: column;">
    
    <header>
        <div class="logo">DriveSchool (ADMIN)</div>
        <div class="header-right">
            <a href="{{ route('home') }}" style="color:#fff; text-decoration:none; margin-right: 15px;">На главную</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" style="background:none; border:none; color:#fff; cursor:pointer; text-decoration:underline;">Выход</button>
            </form>
        </div>
    </header>

    <main style="flex: 1; padding: 40px 20px;">
        
        {{-- Общие уведомления об успехе --}}
        @if(session('success'))
            <div style="max-width: 1100px; margin: 0 auto 20px; background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; text-align: center; font-weight: bold;">
                {{ session('success') }}
            </div>
        @endif

        <div class="admin-grid">
            
            <!-- ЛЕВАЯ КОЛОНКА: ДОБАВЛЕНИЕ ИНСТРУКТОРА -->
            <div class="admin-card">
                <h2>Добавить инструктора</h2>
                
                {{-- Ошибки для формы инструктора --}}
                @if($errors->has('name') || $errors->has('email') || $errors->has('password') || $errors->has('category') || $errors->has('car_img'))
                    <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px;">
                        @foreach($errors->all() as $error)
                            <p style="margin: 0;">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('admin.instructor.create') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label>Имя и Фамилия</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Иванов Иван">

                    <label>Email (для входа)</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="instructor@mail.ru">

                    <label>Пароль</label>
                    <input type="password" name="password" required placeholder="Минимум 6 символов">

                    <label>Категория обучения</label>
                    <select name="category" required>
                        <option value="A" {{ old('category') == 'A' ? 'selected' : '' }}>Категория A (Мотоциклы)</option>
                        <option value="B" {{ old('category') == 'B' ? 'selected' : '' }}>Категория B (Легковые)</option>
                        <option value="C" {{ old('category') == 'C' ? 'selected' : '' }}>Категория C (Грузовые)</option>
                        <option value="D" {{ old('category') == 'D' ? 'selected' : '' }}>Категория D (Автобусы)</option>
                    </select>

                    <label>Фото учебного автомобиля</label>
                    <input type="file" name="car_img" accept="image/*">

                    <button type="submit" class="admin-btn">Создать инструктора</button>
                </form>
            </div>

            <!-- ПРАВАЯ КОЛОНКА: ДОБАВЛЕНИЕ СЛОТА -->
            <div class="admin-card">
                <h2>Добавить свободное время</h2>
                
                {{-- Ошибки для формы слота --}}
                @if($errors->has('instructor_id') || $errors->has('start_time') || $errors->has('end_time') || $errors->has('topic'))
                    <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px;">
                        @foreach($errors->all() as $error)
                            <p style="margin: 0;">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('admin.slot.create') }}" method="POST">
                    @csrf
                    <label>Выберите инструктора</label>
                    <select name="instructor_id" required>
                        @foreach($instructors as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->name }} (Кат. {{ $inst->category }})</option>
                        @endforeach
                    </select>

                    <label>Тема занятия (Площадка/Город)</label>
                    <input type="text" name="topic" required placeholder="Например: Площадка" value="{{ old('topic') }}">

                    <label>Время начала</label>
                    <input type="datetime-local" name="start_time" required value="{{ old('start_time') }}">

                    <label>Время окончания</label>
                    <input type="datetime-local" name="end_time" required value="{{ old('end_time') }}">

                    <button type="submit" class="admin-btn">Добавить слот</button>
                </form>
            </div>

        </div>

        <!-- НИЖНИЙ БЛОК: УЧЕНИКИ И РАСПИСАНИЕ -->
        <div style="max-width: 1100px; margin: 40px auto 0;">
            <div class="admin-card">
                <h2>Ученики и записи</h2>
                
                @if($enrollments->isEmpty())
                    <p style="text-align: center; color: #666; margin-top: 20px;">Пока нет ни одной записи на обучение.</p>
                @else
                    <div class="table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Ученик</th>
                                    <th>Кат.</th>
                                    <th>Инструктор</th>
                                    <th>Статус</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($enrollments as $enroll)
                                <tr>
                                    <td>{{ $enroll->user->name }}</td>
                                    <td>{{ $enroll->category }}</td>
                                    <td>{{ $enroll->instructor->name ?? 'Не назначен' }}</td>
                                    <td>
                                        @if($enroll->is_paid)
                                            <span style="color: green; font-weight: bold;">Оплачено</span>
                                        @else
                                            <span style="color: orange;">Ожидает</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

    </main>

    <footer style="margin-top: auto; text-align: center; padding: 20px; color: #fff;">
        DriveSchool © 2026. Все права защищены.<br>
        Панель администратора
    </footer>
</div>

</body>
</html>