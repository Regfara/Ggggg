{{-- Компонент шапки сайта. Подключается на каждой странице: <x-header title="..." /> --}}
@props(['title' => 'Главная'])

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} — Научный прогресс</title>
    <style>{!! file_get_contents(resource_path('css/app.css')) !!}</style>
</head>
<body>

<header class="header">
    <div class="container header__inner">
        <a href="{{ route('home') }}" class="logo">
            <span class="logo__mark">НП</span>
            <span class="logo__text">Научный прогресс</span>
        </a>

        <nav class="nav">
            <a href="{{ route('home') }}" class="nav__link {{ request()->routeIs('home') ? 'nav__link--active' : '' }}">Главная</a>
            <a href="{{ route('category') }}" class="nav__link {{ request()->routeIs('category') ? 'nav__link--active' : '' }}">Категория</a>
            <a href="{{ route('journalist') }}" class="nav__link {{ request()->routeIs('journalist', 'articles.*') ? 'nav__link--active' : '' }}">Журналист</a>
            <a href="{{ route('admin') }}" class="nav__link {{ request()->routeIs('admin') ? 'nav__link--active' : '' }}">Админ</a>
        </nav>

        <div class="user-menu">
            @auth
                <span class="user-menu__name">{{ auth()->user()->login }}</span>
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button class="btn btn--small btn--light" type="submit">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn--small btn--light">Войти</a>
                <a href="{{ route('register') }}" class="btn btn--small btn--primary">Регистрация</a>
            @endauth
        </div>
    </div>
</header>

<main class="main">
