@extends('layouts.app')

@section('title', 'Portfolio - Suci Ramadhani')
@section('body-class', 'portfolio-page')

@section('content')

<div class="portfolio-container">

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-content">

                <div class="hero-text">
                    <h2>Hello,</h2>
                    <h1>I Am <span class="highlight">Suci Ramadhani</span></h1>
                    <p class="subtitle">Software Engineering Student & Web Developer</p>
                    <p class="description">
                        Passionate about technology, system development, and digital innovation.
                    </p>

                    <a href="{{ asset('assets/CV-SuciRamadhani.pdf') }}" download target="_blank" class="btn-primary">
                        Download CV
                    </a>

                    <div class="social-links">
                        <a href="https://www.instagram.com/scixrmdni__/" target="_blank">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://github.com/" target="_blank">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="https://www.linkedin.com/in/suci-ramadhani-31a98238a" target="_blank">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>

                    <p class="email-info">
                        Email me at:
                        <a href="mailto:ssuci122@gmail.com">ssuci122@gmail.com</a>
                    </p>
                </div>

                <div class="hero-image">
                    <div class="image-wrapper">
                        <div class="circle-bg"></div>
                        <img src="{{ asset('images/suci-profile.png') }}" alt="Foto Profil">
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <h2 class="section-title">About Me</h2>

            <div class="about-content">
                <p>
                    <span class="highlight-text">Mahasiswa Software Engineering di Universitas Negeri Makassar</span>
                </p>
                <p>
                    Saya memiliki ketertarikan pada pengembangan sistem, teknologi, dan inovasi digital.
                    Saya senang merancang solusi perangkat lunak yang efisien serta mudah digunakan.
                    Selain itu, saya tertarik pada bisnis dan UI/UX design untuk menciptakan pengalaman yang menarik.
                </p>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="skills">
        <div class="container">
            <h2 class="section-title">My Skills</h2>

            <div class="skills-grid">
                <div class="skill-item">
                    <img src="{{ asset('assets/icons/html.jpeg') }}" alt="HTML">
                </div>
                <div class="skill-item">
                    <img src="{{ asset('assets/icons/css.jpeg') }}" alt="CSS">
                </div>
                <div class="skill-item">
                    <img src="{{ asset('assets/icons/JavaScript.jpeg') }}" alt="JS">
                </div>
                <div class="skill-item">
                    <img src="{{ asset('assets/icons/React.jpeg') }}" alt="React">
                </div>
                <div class="skill-item">
                    <img src="{{ asset('assets/icons/GitHub.jpeg') }}" alt="GitHub">
                </div>
                <div class="skill-item">
                    <img src="{{ asset('assets/icons/Figma.jpeg') }}" alt="Figma">
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="portfolio" class="portfolio">
        <div class="container">
            <h2 class="section-title">Projects</h2>

            <div class="portfolio-grid">

                <div class="portfolio-card">
                    <div class="card-icon"><i class="fas fa-briefcase"></i></div>
                    <h3>Sistem Manajemen Karyawan</h3>
                    <p class="company">ASP.NET Core MVC</p>
                    <p class="description">
                        Website untuk mengelola data karyawan & manajer dengan fitur CRUD, login, serta konsep OOP.
                    </p>
                </div>

                <div class="portfolio-card highlight-card">
                    <div class="card-icon"><i class="fas fa-hotel"></i></div>
                    <h3>Sistem Reservasi Hotel</h3>
                    <p class="company">C# & SQL Server</p>
                    <p class="description">
                        Sistem reservasi hotel ala Traveloka untuk admin & pelanggan.
                    </p>
                </div>

                <div class="portfolio-card">
                    <div class="card-icon"><i class="fas fa-chart-bar"></i></div>
                    <h3>Sistem Analisis Data Mahasiswa</h3>
                    <p class="company">ASP.NET MVC</p>
                    <p class="description">
                        Dashboard interaktif untuk analisis performa akademik mahasiswa.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="contact">
        <div class="container">

            <h2 class="section-title">Contact Me</h2>

            <div class="contact-content">

                <div class="contact-info">

                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>Email</h4>
                            <p>ssuci122@gmail.com</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h4>Phone</h4>
                            <p>0896-1825-1845</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Location</h4>
                            <p>Makassar, Indonesia</p>
                        </div>
                    </div>

                </div>

                <form class="contact-form">
                    <input type="text" placeholder="Your Name" required>
                    <input type="email" placeholder="Your Email" required>
                    <textarea placeholder="Your Message" rows="5" required></textarea>
                    <button type="submit" class="btn-primary">Send Message</button>
                </form>

            </div>

        </div>
    </section>

</div>

@endsection
