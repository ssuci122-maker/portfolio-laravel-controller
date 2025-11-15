@extends('layouts.app')

@section('title', 'Journey - Suci Ramadhani')

@section('content')

<!-- Animated Background Stars -->
<div class="stars">
    <div class="star"></div>
    <div class="star"></div>
    <div class="star"></div>
    <div class="star"></div>
    <div class="star"></div>
    <div class="star"></div>
</div>

<!-- Main Container -->
<div class="container">

    <!-- Hero Section -->
    <div class="hero-section">
        <h1>🚀 My Journey</h1>
        <p class="subtitle">
            Setiap langkah adalah pembelajaran, setiap tantangan adalah kesempatan untuk tumbuh.
            Ini adalah cerita perjalananku dalam dunia teknologi dan pengembangan diri.
        </p>

        <div class="journey-quote">
            "The journey of a thousand miles begins with a single step" - Lao Tzu
        </div>
    </div>

    <!-- Timeline -->
    <div class="timeline">

        <!-- ITEM 1 -->
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-date">2019</div>
            <div class="timeline-content">
                <h3>Mulai Belajar Teknologi</h3>
                <p>
                    Pertama kali mengenal dunia teknologi dan mulai belajar komputer dasar.
                    Dari sinilah perjalanan dimulai.
                </p>
            </div>
        </div>

        <!-- ITEM 2 -->
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-date">2020</div>
            <div class="timeline-content">
                <h3>Membuat Proyek Pertama</h3>
                <p>
                    Membuat proyek kecil seperti website sederhana, desain UI/UX dasar,
                    dan mulai mempelajari HTML & CSS.
                </p>
            </div>
        </div>

        <!-- ITEM 3 -->
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-date">2021</div>
            <div class="timeline-content">
                <h3>Belajar Pemrograman Lebih Serius</h3>
                <p>
                    Mulai mendalami JavaScript, PHP, dan memahami dasar-dasar logic program.
                    Termasuk mengikuti kelas dan bootcamp.
                </p>
            </div>
        </div>

        <!-- ITEM 4 -->
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-date">2022</div>
            <div class="timeline-content">
                <h3>Masuk Dunia Framework</h3>
                <p>
                    Mempelajari Laravel dan mulai membuat aplikasi CRUD, autentikasi,
                    serta proyek berbasis database.
                </p>
            </div>
        </div>

        <!-- ITEM 5 -->
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-date">2023</div>
            <div class="timeline-content">
                <h3>Proyek Besar & Kolaborasi</h3>
                <p>
                    Berkolaborasi dalam proyek kelompok, menggunakan GitHub,
                    dan menerapkan version control.
                </p>
            </div>
        </div>

        <!-- ITEM 6 -->
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-date">2024</div>
            <div class="timeline-content">
                <h3>Tingkat Lanjut & Pengembangan Diri</h3>
                <p>
                    Fokus meningkatkan skill backend dan frontend, serta mengembangkan
                    portofolio pribadi yang lebih profesional.
                </p>
            </div>
        </div>

        <!-- ITEM 7 -->
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-date">2025</div>
            <div class="timeline-content">
                <h3>Masih Terus Belajar 🚀</h3>
                <p>
                    Tetap belajar teknologi baru, membuka peluang baru,
                    dan memperluas pengalaman di dunia pengembangan.
                </p>
            </div>
        </div>

    </div>

    <!-- Stats Section -->
    <div class="stats-section">
        <h2>📊 Journey in Numbers</h2>

        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">5+</div>
                <div class="stat-label">Years Learning</div>
            </div>

            <div class="stat-item">
                <div class="stat-number">10+</div>
                <div class="stat-label">Projects Completed</div>
            </div>

            <div class="stat-item">
                <div class="stat-number">6+</div>
                <div class="stat-label">Technologies Mastered</div>
            </div>

            <div class="stat-item">
                <div class="stat-number">∞</div>
                <div class="stat-label">Lines of Code</div>
            </div>
        </div>
    </div>

    <!-- Footer Message -->
    <div class="footer-message">
        <h3>💫 What's Next?</h3>
        <p>
            Perjalanan ini masih panjang dan aku excited dengan apa yang akan datang!
            Setiap hari adalah kesempatan untuk belajar sesuatu yang baru, meet amazing people,
            dan create something meaningful. Thank you for being part of my journey! 💛
        </p>
    </div>

</div>

@endsection
