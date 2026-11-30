<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>О нас - DriveSchool</title>
    <link rel="stylesheet" href="{{ asset('css/drive-school.css') }}">
</head>
<body style="background-image: url('{{ asset('images/bg-japan.jpg') }}') !important; background-size: cover !important; background-position: center !important; background-attachment: fixed !important;">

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
            @auth
                <a href="{{ route('dashboard') }}" style="color:#fff; text-decoration:none; font-weight:bold;">Личный кабинет</a> | 
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color:#fff; text-decoration:none;">Выход</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
            @else
                <a href="{{ route('login') }}" style="color:#fff; text-decoration:none;">Вход</a>
            @endauth
        </div>
    </header>

    <main style="flex: 1; padding: 40px 20px; display: flex; justify-content: center;">
        <div class="register-card" style="max-width: 900px; width: 100%; margin: 0 auto;">
            <div class="register-header">
                <h2>О нас</h2>
            </div>
            <div class="register-body" style="text-align: left;">
                <p style="font-size: 16px; line-height: 1.7; color: #333;">
                    DriveSchool — автошкола с современным подходом к обучению.
                    Мы готовим водителей категорий A, B, C и D: от первых занятий на площадке
                    до уверенного вождения в городе.
                </p>
                <p style="font-size: 16px; line-height: 1.7; color: #333;">
                    Наши преимущества: опытные инструкторы, собственный автопарк, гибкий график
                    занятий и прозрачные цены. Мы сопровождаем ученика на всех этапах — от записи
                    до сдачи экзамена в ГИБДД.
                </p>

                <h3 style="color: var(--main-red); margin-top: 30px;">Наши инструкторы</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; margin-top: 15px;">
                    @if($instructors->isEmpty())
                        <p style="color: #666; font-style: italic;">Инструкторы временно не добавлены.</p>
                    @else
                        @foreach($instructors as $instructor)
                            <div style="background:#f4f1ec; border-radius:8px; padding:15px; text-align:center; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                                @if($instructor->car_img)
                                    <img src="{{ asset($instructor->car_img) }}" alt="{{ $instructor->name }}"
                                         style="width:100%; height:110px; object-fit:cover; border-radius:6px;"
                                         onerror="this.style.display='none'">
                                @else
                                    <div style="width:100%; height:110px; background:#ccc; border-radius:6px; display:flex; align-items:center; justify-content:center; color:#666;">Фото авто</div>
                                @endif
                                
                                <!-- ОБРАЩЕНИЕ ЧЕРЕЗ СТРЕЛОЧКУ (ОБЪЕКТЫ ИЗ БД) -->
                                <p style="margin:10px 0 4px; font-weight:bold; color: var(--main-red);">{{ $instructor->name }}</p>
                                <p style="margin:0; font-size:13px; color:#555;">Категория: {{ $instructor->category ?? 'B' }}</p>
                                <p style="margin:4px 0 0; color:#c9a227;">★★★★★</p>
                            </div>
                        @endforeach
                    @endif
                </div>

                <h3 style="color: var(--main-red); margin-top: 30px;">Контакты</h3>
                <p style="font-size: 16px; line-height: 1.7; color: #333;">
                    Адрес: г. Ульяновск, ул. Пушкина, 1<br>
                    Телефон: +7 (999) 123-45-67<br>
                    Режим работы: пн–сб, 09:00–20:00
                </p>
            </div>
        </div>
    </main>

    <footer>
        DriveSchool © 2026. Все права защищены.<br>
        Телефон: +7 (999) 123-45-67
    </footer>
</div>

</body>
</html>