@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/contact.css') }}">
@endsection

@section('content')

<div class="contact-page">

    <div class="contact-header">
        <h1>Свяжитесь с PRO GYM</h1>
        <p>Мы всегда готовы помочь вам подобрать идеальное оборудование</p>
    </div>

    <div class="contact-container">

        <div class="contact-card">
            <h3>📍 Адрес</h3>
            <p>г. Ижевск<br>ул. Карла Маркса, д. 3</p>
        </div>

        <div class="contact-card">
            <h3>📞 Телефон</h3>
            <p>8 800 353 35 35</p>
        </div>

        <div class="contact-card">
            <h3>✉ Email</h3>
            <p>gympro@mail.ru</p>
        </div>

        <div class="contact-card">
            <h3>⏰ Время работы</h3>
            <p>Пн-Вс<br>09:00 — 21:00</p>
        </div>

    </div>

    <div class="contact-map">
        <iframe 
        src="https://maps.google.com/maps?q=Izhevsk&t=&z=13&ie=UTF8&iwloc=&output=embed"
        loading="lazy"></iframe>
    </div>

</div>


<footer class="footer">

<div class="footer-container">

<div class="footer-block">
<h3>PRO GYM</h3>
<p>Интернет-магазин тренажёров и спортивного оборудования.</p>
</div>

<div class="footer-block">
<h4>Навигация</h4>
<a href="/">Главная</a>
<a href="/catalog">Каталог</a>
<a href="/contact">Контакты</a>
</div>

<div class="footer-block">
<h4>Контакты</h4>
<p>📍 Ижевск</p>
<p>📞 8 800 353 35 35</p>
<p>✉ gympro@mail.ru</p>
</div>

<div class="footer-block">
<h4>Мы в соцсетях</h4>
<p>Telegram</p>
<p>VK</p>
<p>YouTube</p>
</div>

</div>

<div class="footer-bottom">
© {{ date('Y') }} PRO GYM — Все права защищены
</div>

</footer>

@endsection