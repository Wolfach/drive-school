<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Помощь в навигации - DriveSchool</title>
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
        <div class="register-card" style="max-width: 800px; width: 100%; margin: 0 auto;">
            <div class="register-header">
                <h2>Помощь в навигации</h2>
            </div>
            <div class="register-body" style="text-align: left;">
                
                @foreach($sections as $index => $section)
                    <div style="margin-bottom: 25px; padding-bottom: 20px; {{ $index < count($sections) - 1 ? 'border-bottom: 1px solid #b3a89e;' : '' }}">
                        <h3 style="color: var(--main-red); margin: 0 0 8px; font-size: 18px;">
                            {{ $index + 1 }}. {{ $section['title'] }}
                        </h3>
                        <p style="margin: 0; font-size: 15px; line-height: 1.7; color: #333;">
                            {{ $section['text'] }}
                        </p>
                    </div>
                @endforeach

                <div style="background: #e2dbd1; border-radius: 8px; padding: 20px; text-align: center; margin-top: 30px;">
                    <p style="margin: 0 0 15px; font-size: 16px; color: #333; font-weight: bold;">
                        Не нашли ответ на свой вопрос?
                    </p>
                    <a href="{{ route('about') }}" class="register-btn" style="display: inline-block; width: auto; padding: 10px 30px; text-decoration: none;">
                        Связаться с нами
                    </a>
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