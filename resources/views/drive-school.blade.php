<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DriveSchool - Автошкола</title>
    <link rel="stylesheet" href="{{ asset('css/drive-school.css') }}">
</head>

<div class="page-wrapper">
    <header>
        <div class="logo">DriveSchool</div>
        
        <div class="header-links">
            <a href="{{ route('navigation.help') }}">Помощь в навигации</a>
            <a href="{{ route('about') }}">О нас</a>
            <a href="#">Контакты</a>
        </div>
        
        <div class="header-right">
            г. Ульяновск, ул. Пушкина, 1<br>
            
            @auth
                <span style="color: #fff; margin-right: 10px;">Привет, {{ Auth::user()->name }}!</span>
                
                <a href="{{ route('dashboard') }}" style="color: #fff; text-decoration: none; font-weight: bold; margin-right: 10px;">Личный кабинет</a>
                
                @if(Auth::user()->email === 'wolfach1@gmail.com')
                    <a href="{{ route('admin.index') }}" style="display: inline-block; background-color: #ffcc00; color: #000; padding: 5px 10px; border-radius: 5px; font-weight: bold; text-decoration: none; margin-right: 10px; font-size: 12px;">
                        ⚙️ АДМИНКА
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: #fff; cursor: pointer; font-size: 12px; text-decoration: underline; padding: 0;">
                        Выйти
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" style="color: #fff; text-decoration: none;">Профиль</a>
                <span style="color: #fff;">|</span>
                <a href="{{ route('register') }}" style="color: #fff; text-decoration: none;">Регистрация</a>
            @endauth
        </div>
    </header>

    <main>
        
        <section class="info-section">
            <h1>Автошкола DriveSchool</h1>
            <p>Мы обучаем вождению с 2010 года. Наши инструкторы — настоящие профессионалы, а автопарк обновляется каждый год. Мы гарантируем качественную подготовку и помощь в сдаче экзаменов в ГИБДД с первого раза.</p>
        </section>

        <section class="categories-section">
            <div class="categories-top-text">Наши категории обучения</div>

            <div class="categories-grid">
                @foreach($categories as $cat)
                <a href="#" class="cat-item">
                    <div class="cat-letter">{{ $cat['letter'] }}</div>
                    <div class="cat-box">
                        {{ $cat['title'] }}<br>
                        <small>{{ $cat['desc'] }}</small>
                    </div>
                </a>
                @endforeach
            </div>
        </section>

        <section class="instructors-section">
            <h2 class="instructors-title">Наши инструкторы</h2>
            
            <div class="instructors-grid">
                @if($instructors->isEmpty())
                    <p style="color: #333; text-align: center; width: 100%; font-size: 18px; background: rgba(255,255,255,0.8); padding: 20px; border-radius: 10px;">
                        Инструкторы пока не добавлены в базу данных. Добавьте их через админ-панель.
                    </p>
                @else
                    @foreach($instructors as $instructor)
                    <div class="instructor-card">
                        <!-- Фото-заглушка -->
                        <div class="photo-placeholder" style="font-size: 36px; font-weight: bold; color: #fff; background-color: var(--main-red);">
                            {{ mb_substr($instructor->name, 0, 1) }}
                        </div>
                        
                        <!-- Данные из базы (ОБЪЕКТЫ) -->
                        <div class="instructor-name">{{ $instructor->name }}</div>
                        <div class="instructor-exp">Инструктор по вождению</div>

                        <div class="auto-image-wrapper">
                            @if($instructor->car_img)
                                <img src="{{ asset($instructor->car_img) }}" alt="Учебный автомобиль" class="auto-image">
                            @else
                                <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:#ddd; color:#666; font-size:12px;">Фото не загружено</div>
                            @endif
                        </div>
                        
                        <div class="rating">★★★★★</div>
                        
                        <div style="display: flex; flex-direction: column; gap: 8px; margin-top: auto; width: 100%;">
                            <a href="{{ route('instructor.details', $instructor->id) }}" class="more-btn" style="display: block; text-align: center; text-decoration: none; padding: 8px 20px; box-sizing: border-box;">
    Подробнее
</a>
                            
                            @auth
                                <!-- Передаем РЕАЛЬНЫЙ ID из БД -->
                                <a href="{{ route('dashboard', ['instructor_id' => $instructor->id]) }}" class="register-btn" style="text-decoration: none; text-align: center; padding: 8px; font-size: 14px; margin-top: 0;">
                                    Записаться
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="register-btn" style="text-decoration: none; text-align: center; padding: 8px; font-size: 14px; margin-top: 0;">
                                    Войти и записаться
                                </a>
                            @endauth
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </section>

    </main>

    <footer>
        DriveSchool © 2026. Все права защищены.<br>
        Телефон: +7 (999) 123-45-67
    </footer>
</div>

</body>
</html>