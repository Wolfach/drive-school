<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $instructor->name }} - DriveSchool</title>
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
        <div class="register-card" style="max-width: 700px; width: 100%; margin: 0 auto;">
            <div class="register-header">
                <h2>{{ $instructor->name }}</h2>
                <p style="color: #666; margin-top: 5px;">Инструктор по вождению (Категория {{ $instructor->category }})</p>
            </div>
            
            <div class="register-body" style="text-align: left;">
                
                <!-- Блок с фото авто -->
                <div style="margin-bottom: 20px;">
                    @if($instructor->car_img)
                        <img src="{{ asset($instructor->car_img) }}" alt="Авто" style="width: 100%; max-height: 300px; object-fit: cover; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
                    @else
                        <div style="width: 100%; height: 200px; background: #ddd; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #666;">Фото автомобиля отсутствует</div>
                    @endif
                </div>

                <!-- Информация -->
                <div style="background: #f4f1ec; padding: 20px; border-radius: 8px; border-left: 4px solid var(--main-red);">
                    <h3 style="color: var(--main-red); margin-top: 0;">Обо мне</h3>
                    <p style="font-size: 16px; line-height: 1.6; color: #333;">
                        {{ $instructor->description ?? 'Инструктор пока не добавил информацию о себе.' }}
                    </p>
                </div>

                <!-- Кнопка записи -->
                <div style="text-align: center; margin-top: 30px;">
                    @auth
                        <a href="{{ route('dashboard', ['instructor_id' => $instructor->id]) }}" class="register-btn" style="display: inline-block; text-decoration: none; padding: 12px 40px;">
                            Записаться к инструктору
                        </a>
                    @else
                        <p style="color: #666; margin-bottom: 15px;">Чтобы записаться, войдите в систему.</p>
                        <a href="{{ route('login') }}" class="register-btn" style="display: inline-block; text-decoration: none; padding: 12px 40px;">
                            Войти
                        </a>
                    @endauth
                </div>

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