<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - Suci Ramadhani</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="style.css">
    <!-- Font Awesome untuk icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header & Navigation -->
    <header>
        <nav class="navbar">
            <div class="container">
                <div class="logo">Suci Ramadhani</div>

                <!-- Tombol hamburger (akan tampil di HP) -->
                <div class="hamburger" id="hamburger">
                    <i class="fas fa-bars"></i>
                </div>
                
                <ul class="nav-menu">
                    <li><a href="{{ url('/welcome') }}">Home</a></li>
                    <li><a href="{{ url('/hobby') }}">Hobby</a></li>
                    <li><a href="{{ url('/journey') }}">Journey</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h2>Hello,</h2>
                    <h1>I Am <span class="highlight">Suci Ramadhani</span></h1>
                    <p class="subtitle">Software Engineering Student & Web Developer</p>
                    <p class="description">Passionate about technology, system development, and digital innovation.</p>
                    <a href="assets/CV-SuciRamadhani.pdf" download target="_blank" class="btn-primary">Download CV</a>

                    <div class="social-links">
                        <a href="https://www.instagram.com/scixrmdni__/" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="https://github.com/" target="_blank"><i class="fab fa-github"></i></a>
                        <a href="https://www.linkedin.com/in/suci-ramadhani-31a98238a" target="_blank"><i class="fab fa-linkedin-in"></i></a>  
                    </div>
                    <p class="email-info">Email me at: <a href="mailto:suci.ramadhani@example.com">ssuci122@gmail.com</a></p>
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
                    Saya senang mempelajari bagaimana merancang serta membangun solusi perangkat lunak yang efisien dan mudah digunakan. 
                    Selain itu, saya juga tertarik pada dunia bisnis dan UI/UX design, dengan fokus untuk menciptakan pengalaman pengguna yang menarik dan intuitif.
                </p>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="skills">
        <div class="container">
            <h2 class="section-title">My Skills</h2>
            
            <div class="skills-grid">
                <div class="skill-item"><img src="{{ asset('assets/icons/html.jpeg') }}" alt="HTML"></div>
                <div class="skill-item"><img src="{{ asset('assets/icons/css.jpeg') }}" alt="CSS"></div>
                <div class="skill-item"><img src="{{ asset('assets/icons/JavaScript.jpeg') }}" alt="JavaScript"></div>
                <div class="skill-item"><img src="{{ asset('assets/icons/React.jpeg') }}" alt="React"></div>
                <div class="skill-item"><img src="{{ asset('assets/icons/GitHub.jpeg') }}" alt="GitHub"></div>
                <div class="skill-item"><img src="{{ asset('assets/icons/Figma.jpeg') }}" alt="Figma"></div>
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
                        Website berbasis web untuk mengelola data karyawan dan manajer dengan fitur CRUD, login, serta konsep OOP.
                    </p>
                </div>

                <div class="portfolio-card highlight-card">
                    <div class="card-icon"><i class="fas fa-hotel"></i></div>
                    <h3>Sistem Reservasi Hotel</h3>
                    <p class="company">C# & SQL Server</p>
                    <p class="description">
                        Sistem reservasi hotel berbasis marketplace seperti Traveloka yang dapat dikelola oleh admin dan pelanggan.
                    </p>
                </div>

                <div class="portfolio-card">
                    <div class="card-icon"><i class="fas fa-chart-bar"></i></div>
                    <h3>Sistem Analisis Data Mahasiswa</h3>
                    <p class="company">ASP.NET MVC & Database</p>
                    <p class="description">
                        Dashboard interaktif untuk analisis performa akademik mahasiswa dengan visualisasi data dinamis.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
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
                            <p>089618251845</p>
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

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2025 Suci Ramadhani. All rights reserved.</p>
            <div class="footer-social">
                <a href="https://www.instagram.com/scixrmdni__/" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="https://github.com/" target="_blank"><i class="fab fa-github"></i></a>
                <a href="https://www.linkedin.com/in/suci-ramadhani-31a98238a" target="_blank"><i class="fab fa-linkedin-in"></i></a>  
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
    <script src="{{ asset('js/script.js') }}" defer></script>
</body>
</html>
