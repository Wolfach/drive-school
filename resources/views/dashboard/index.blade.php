<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - DriveSchool</title>
    <link rel="stylesheet" href="{{ asset('css/drive-school.css') }}">
</head>
<body style="background-image: url('{{ asset('images/bg-japan.png') }}') !important; background-size: cover !important; background-position: center !important; background-attachment: fixed !important;">

<div class="page-wrapper" style="min-height: 100vh; display: flex; flex-direction: column;">

    <header>
        <div class="logo">DriveSchool</div>
        <div class="header-links">
            <a href="{{ route('navigation.help') }}">Помощь в навигации</a>
            <a href="{{ route('about') }}">О нас</a>
            <a href="{{ route('home') }}">Главная</a>
        </div>
        <div class="header-right">
            г. Ульяновск, ул. Пушкина, 1<br>
            <span style="color: #fff;">Привет, {{ Auth::user()->name }}!</span>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" style="background:none; border:none; color:#fff; text-decoration:underline; cursor:pointer; padding:0;">Выход</button>
            </form>
        </div>
    </header>

    <main style="flex: 1; padding: 40px 20px; display: flex; justify-content: center;">
        
        <div style="background-color: #f4f1ec; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); width: 100%; max-width: 800px; margin: 0 auto; overflow: hidden;">
            
            <div style="background-color: #222; color: #fff; padding: 20px; text-align: center;">
                <h2 style="margin: 0; font-family: 'Noto Serif JP', serif; color: #fff; font-size: 24px;">Личный кабинет</h2>
            </div>

            <div style="padding: 30px;">
                
                @if(session('success'))
                    <div style="background:#d4edda; color:#155724; padding:15px; border-radius:5px; margin-bottom:20px;">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div style="background:#f8d7da; color:#721c24; padding:15px; border-radius:5px; margin-bottom:20px;">{{ session('error') }}</div>
                @endif

                {{-- МОИ ЗАПИСИ НА ОБУЧЕНИЕ --}}
                @if($enrollments->isNotEmpty())
                    <h3 style="color: var(--main-red, #8a1717); margin-top: 0;">Мои курсы</h3>
                    
                    @foreach($enrollments as $enrollment)
                        <div style="background: #e2dbd1; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                            <p style="font-size: 16px; margin: 5px 0;"><strong>Категория:</strong> {{ $enrollment->category }}</p>
                            <p style="font-size: 16px; margin: 5px 0;"><strong>Инструктор:</strong> {{ $enrollment->instructor->name ?? 'Назначается...' }}</p>
                            <p style="font-size: 16px; margin: 5px 0;"><strong>Статус:</strong> 
                                <span style="color: {{ $enrollment->is_paid ? 'green' : 'orange' }}; font-weight: bold;">
                                    {{ $enrollment->is_paid ? 'Оплачено (Активно)' : 'Ожидает оплаты' }}
                                </span>
                            </p>

                            @if(!$enrollment->is_paid)
                                <form action="{{ route('dashboard.pay', $enrollment->id) }}" method="POST" style="margin-top: 15px;">
                                    @csrf
                                    <button type="submit" style="background-color: #8a1717; color: #fff; border: none; padding: 10px 20px; border-radius: 5px; font-weight: bold; cursor: pointer;">Оплатить курс</button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                @endif

                {{-- РАСПИСАНИЕ (только если есть оплаченные курсы) --}}
                @if($enrollments->where('is_paid', true)->isNotEmpty())
                    <div style="border-top: 2px solid #b3a89e; padding-top: 20px; margin-top: 20px;">
                        <h3 style="color: var(--main-red, #8a1717);">Ваше расписание</h3>
                        
                        @if($mySchedules->isEmpty())
                            <p style="color: #666; font-style: italic;">У вас пока нет запланированных занятий.</p>
                        @else
                            <ul style="list-style: none; padding: 0;">
                                @foreach($mySchedules as $schedule)
                                    <li style="background: #e8f5e9; padding: 15px; margin-bottom: 10px; border-left: 4px solid green; border-radius: 4px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                                        <div>
                                            <strong style="color: #2e7d32;">{{ \Carbon\Carbon::parse($schedule->start_time)->format('d.m.Y H:i') }}</strong> 
                                            — {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }} <br>
                                            <span style="font-size: 14px; color: #333;">{{ $schedule->topic }} (Инструктор: {{ $schedule->instructor->name }})</span>
                                        </div>
                                        <form action="{{ route('dashboard.cancel', $schedule->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" style="background: #cc0000; color: #fff; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer; font-size: 12px; font-weight: bold;">Отменить</button>
                                        </form>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <h3 style="color: var(--main-red, #8a1717); margin-top: 30px;">Доступное время для записи</h3>
                        @if($availableSlots->isEmpty())
                            <p style="color: #666; font-style: italic;">Свободных слотов пока нет.</p>
                        @else
                            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 15px;">
                                @foreach($availableSlots as $slot)
                                    <div style="background: #fff; padding: 15px; border: 1px solid #ddd; border-radius: 8px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                                        <div style="font-weight: bold; margin-bottom: 5px;">
                                            {{ \Carbon\Carbon::parse($slot->start_time)->format('d.m.Y') }}
                                        </div>
                                        <div style="color: var(--main-red, #8a1717); font-size: 18px; font-weight: bold; margin-bottom: 10px;">
                                            {{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }}
                                        </div>
                                        <div style="font-size: 13px; color: #666; margin-bottom: 5px;">{{ $slot->topic }}</div>
                                        <div style="font-size: 12px; color: #999; margin-bottom: 15px;">Инструктор: {{ $slot->instructor->name }}</div>
                                        
                                        <form action="{{ route('dashboard.book') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="schedule_id" value="{{ $slot->id }}">
                                            <button type="submit" style="background-color: #8a1717; color: #fff; border: none; padding: 8px; border-radius: 5px; width: 100%; font-weight: bold; cursor: pointer;">Записаться</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

                {{-- ФОРМА ЗАПИСИ К ДРУГОМУ ИНСТРУКТОРУ --}}
                <div style="margin-top: 40px; border-top: 2px dashed #ccc; padding-top: 20px;">
                    <h3 style="color: var(--main-red, #8a1717); text-align: center; margin-bottom: 20px;">Записаться к другому инструктору</h3>
                    
                    <form action="{{ route('dashboard.enroll') }}" method="POST">
                        @csrf
                        
                        <div style="margin-bottom: 15px;">
                            <label style="color: var(--main-red, #8a1717); font-weight: bold; display: block; margin-bottom: 5px;">Категория</label>
                            <select name="category" id="categorySelect" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px; font-size: 16px; background: #fff;">
                                <option value="A">Категория A</option>
                                <option value="B" selected>Категория B</option>
                                <option value="C">Категория C</option>
                                <option value="D">Категория D</option>
                            </select>
                        </div>

                        <div style="margin-bottom: 15px;">
                            <label style="color: var(--main-red, #8a1717); font-weight: bold; display: block; margin-bottom: 5px;">Инструктор</label>
                            <select name="instructor_id" id="instructorSelect" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px; font-size: 16px; background: #fff;">
                                @foreach($instructors as $inst)
                                    <option value="{{ $inst->id }}" data-category="{{ $inst->category }}">
                                        {{ $inst->name }} @if($inst->category) (Кат. {{ $inst->category }}) @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" style="background-color: #8a1717; color: #fff; border: none; padding: 12px; border-radius: 5px; width: 100%; font-weight: bold; font-size: 16px; cursor: pointer;">Записаться</button>
                    </form>
                </div>

            </div>
        </div>
    </main>

    <footer style="background-color: #222; color: #fff; text-align: center; padding: 20px;">
        DriveSchool © 2026. Все права защищены.<br>
        Телефон: +7 (999) 123-45-67
    </footer>
</div>

{{-- СКРИПТ ДЛЯ ФИЛЬТРАЦИИ ИНСТРУКТОРОВ ПО КАТЕГОРИИ --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const categorySelect = document.getElementById('categorySelect');
        const instructorSelect = document.getElementById('instructorSelect');
        
        // Сохраняем все оригинальные опции инструкторов
        const allOptions = Array.from(instructorSelect.options);

        function filterInstructors() {
            const selectedCategory = categorySelect.value;
            
            // Очищаем список
            instructorSelect.innerHTML = '';
            
            let hasOptions = false;

            // Проходим по всем опциям и добавляем только те, что подходят по категории
            allOptions.forEach(option => {
                // Если у инструктора категория совпадает с выбранной (или у него вообще нет категории, но мы берем строгое совпадение)
                if (option.getAttribute('data-category') === selectedCategory) {
                    instructorSelect.appendChild(option);
                    hasOptions = true;
                }
            });

            // Если подходящих инструкторов нет
            if (!hasOptions) {
                const placeholder = document.createElement('option');
                placeholder.textContent = 'Нет инструкторов по этой категории';
                placeholder.disabled = true;
                placeholder.selected = true;
                instructorSelect.appendChild(placeholder);
            }
        }

        // При смене категории фильтруем
        categorySelect.addEventListener('change', filterInstructors);
        
        // Запускаем фильтр при загрузке страницы
        filterInstructors();
    });
</script>

</body>
</html>