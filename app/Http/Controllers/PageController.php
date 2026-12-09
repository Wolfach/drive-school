<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class PageController extends Controller
{
    // Страница О нас
    public function about()
    {
        // Берем инструкторов из базы, чтобы вывести их на странице
        $instructors = User::where('role', 'instructor')->get();
        return view('about', compact('instructors'));
    }

    // Страница помощь в навигации
    public function navigationHelp()
    {
        // Массив разделов для страницы
        $sections = [
            [
                'title' => 'Как записаться на обучение',
                'text'  => 'Выберите категорию на главной странице, нажмите «Записаться» и заполните форму. После регистрации вы получите доступ в личный кабинет.',
            ],
            [
                'title' => 'Личный кабинет',
                'text'  => 'После входа в систему вам доступны расписание занятий, данные инструктора и история платежей. Вход — по кнопке «Вход» в правом верхнем углу.',
            ],
            [
                'title' => 'Регистрация и вход',
                'text'  => 'Для создания аккаунта нажмите «Регистрация» в шапке сайта. Если забыли пароль — обратитесь к администратору по телефону из подвала сайта.',
            ],
            [
                'title' => 'Выбор категории',
                'text'  => 'На главной странице представлены категории A, B, C, D. Нажмите на нужную карточку, чтобы увидеть подробности и стоимость обучения.',
            ],
            [
                'title' => 'Связь с инструктором',
                'text'  => 'Контакты вашего инструктора отображаются в личном кабинете после записи на курс.',
            ],
        ];

        return view('navigation-help', compact('sections'));
    }

    // Страница Подробнее об инструкторе
    public function instructorDetails($id)
    {
        // Ищем инструктора по ID
        $instructor = User::where('role', 'instructor')->findOrFail($id);
        
        return view('instructor-details', compact('instructor'));
    }
}