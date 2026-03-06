@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endsection

@section('content')

<div class="hero">
    <div class="hero-content">
        <h1>PRO GYM — Магазин тренажёров</h1>
        <p>Беговые дорожки, велотренажёры, гантели и силовое оборудование</p>
        <a href="{{ route('catalog') }}" class="hero-btn">Перейти в каталог</a>
    </div>
</div>

<section class="products-section">
    <h2 class="section-title">Популярные тренажёры</h2>

    <div class="products">
        @foreach($products as $product)
            <div class="product-card">

                <div class="product-img">
                    <img src="{{ asset($product->image_path) }}">
                </div>

                <div class="product-info">
                    <h3>{{ $product->title }}</h3>
                    <p class="price">{{ $product->price }} ₽</p>

                    <a href="{{ route('landing.product', $product->id) }}" class="product-btn">
                        Подробнее
                    </a>
                </div>

            </div>
        @endforeach
    </div>
</section>

<footer class="footer">
    <div class="footer-container">

        <div class="footer-column">
            <h3>FedyaGym</h3>
            <p>Магазин тренажёров и спортивного оборудования.</p>
        </div>

        <div class="footer-column">
            <h4>Навигация</h4>
            <ul>
                <li><a href="/">Главная</a></li>
                <li><a href="/catalog">Каталог</a></li>
                <li><a href="/contact">Контакты</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h4>Контакты</h4>
            <p>📍 Ижевск, Карла Маркса 3</p>
            <p>📞 8 800 353 35 35</p>
            <p>✉️ FedyaGym@mail.ru</p>
        </div>

    </div>

    <div class="footer-bottom">
        © {{ date('Y') }} FedyaGym. Все права защищены.
    </div>
</footer>

@endsection