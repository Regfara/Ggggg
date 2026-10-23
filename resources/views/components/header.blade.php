{{-- Компонент шапки сайта. Подключается на каждой странице: <x-header /> --}}
@props(['title' => 'Научный прогресс'])

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} — Научный прогресс</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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
            <a href="{{ route('journalist') }}" class="nav__link {{ request()->routeIs('journalist') ? 'nav__link--active' : '' }}">Журналист</a>
            <a href="{{ route('admin') }}" class="nav__link {{ request()->routeIs('admin') ? 'nav__link--active' : '' }}">Админ</a>
        </nav>

        <form class="search" action="#" method="get">
            <input class="search__input" type="search" name="q" placeholder="Поиск новостей">
        </form>
    </div>
</header>
<main class="main">
