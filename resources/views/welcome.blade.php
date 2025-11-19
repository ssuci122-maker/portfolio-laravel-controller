@extends('layouts.app')

@section('title', 'Welcome - Suci Ramadhani')

@section('content')
<div class="particles">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
</div>

<div class="hero">
    <img src="{{ asset('images/suci-profile.png') }}" alt="Suci Ramadhani" class="profile-img">
    
    <h1>Hai, Aku Suci Ramadhani 👋</h1>
    <p class="tagline">✨ Creative Developer & Digital Enthusiast ✨</p>

    <p class="subtitle">
        Selamat datang di ruang kreatifku! Tempat di mana ide, kode, dan passion bertemu.
        Mari jelajahi perjalanan, karya, dan hal-hal yang membuatku bersemangat setiap hari.
    </p>

    <div class="intro-text">
        💡 <b>Fun Fact:</b> Aku suka mengubah kopi menjadi kode dan mimpi menjadi kenyataan. 
        Penasaran dengan apa yang aku kerjakan? Jelajahi menu di bawah! 🚀
    </div>

    <div class="menu-links">
        <a href="{{ route('portfolio') }}">
            <i class="fas fa-briefcase"></i>
            <span>Portfolio</span>
            <span class="menu-description">Lihat karya & proyekku</span>
        </a>

        <a href="{{ route('hobby') }}">
            <i class="fas fa-heart"></i>
            <span>Hobby</span>
            <span class="menu-description">Hal yang aku sukai</span>
        </a>

        <a href="{{ route('journey') }}">
            <i class="fas fa-map-marked-alt"></i>
            <span>Journey</span>
            <span class="menu-description">Perjalanan hidupku</span>
        </a>
    </div>

    <div class="socials">
        <p class="socials-title">Let's Connect</p>

        <a href="https://www.instagram.com/scixrmdni__" target="_blank" title="Instagram">
            <i class="fab fa-instagram"></i>
        </a>

        <a href="https://github.com/" target="_blank" title="GitHub">
            <i class="fab fa-github"></i>
        </a>

        <a href="https://www.linkedin.com/in/suci-ramadhani-31a98238a" target="_blank" title="LinkedIn">
            <i class="fab fa-linkedin"></i>
        </a>
    </div>
</div>
@endsection
