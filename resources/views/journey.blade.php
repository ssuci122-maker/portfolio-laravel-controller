<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Journey - Suci Ramadhani</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: linear-gradient(135deg, #1a1d29 0%, #2d1b3d 100%);
      color: #fff;
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
      position: relative;
    }

    /* Animated Background Stars */
    .stars {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
    }

    .star {
      position: absolute;
      width: 2px;
      height: 2px;
      background: #fff;
      border-radius: 50%;
      animation: twinkle 3s infinite;
    }

    .star:nth-child(1) { top: 20%; left: 10%; animation-delay: 0s; }
    .star:nth-child(2) { top: 40%; left: 30%; animation-delay: 1s; }
    .star:nth-child(3) { top: 60%; left: 70%; animation-delay: 0.5s; }
    .star:nth-child(4) { top: 80%; left: 20%; animation-delay: 1.5s; }
    .star:nth-child(5) { top: 30%; left: 80%; animation-delay: 2s; }
    .star:nth-child(6) { top: 70%; left: 50%; animation-delay: 0.8s; }

    @keyframes twinkle {
      0%, 100% { opacity: 0.3; transform: scale(1); }
      50% { opacity: 1; transform: scale(1.5); }
    }

    /* Header Navigation */
    header {
      position: relative;
      z-index: 100;
      padding: 25px 50px;
      background: rgba(21, 24, 32, 0.9);
      backdrop-filter: blur(10px);
      display: flex;
      justify-content: center;
      gap: 40px;
      border-bottom: 2px solid rgba(255, 149, 0, 0.3);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    header a {
      color: #fff;
      text-decoration: none;
      font-weight: 600;
      font-size: 1.1rem;
      padding: 10px 20px;
      border-radius: 25px;
      transition: all 0.3s ease;
      position: relative;
    }

    header a::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 0;
      height: 2px;
      background: #FF9500;
      transition: width 0.3s ease;
    }

    header a:hover {
      color: #FF9500;
      background: rgba(255, 149, 0, 0.1);
    }

    header a:hover::after {
      width: 80%;
    }

    /* Main Container */
    .container {
      position: relative;
      z-index: 1;
      max-width: 1000px;
      margin: 0 auto;
      padding: 60px 20px 100px;
    }

    /* Hero Section */
    .hero-section {
      text-align: center;
      margin-bottom: 80px;
      animation: fadeInDown 1s ease;
    }

    h1 {
      font-size: 3.5rem;
      background: linear-gradient(135deg, #FF9500, #FFB84D);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 20px;
      font-weight: 700;
      animation: glow 3s ease-in-out infinite;
    }

    @keyframes glow {
      0%, 100% { filter: drop-shadow(0 0 10px rgba(255, 149, 0, 0.5)); }
      50% { filter: drop-shadow(0 0 20px rgba(255, 149, 0, 0.8)); }
    }

    .subtitle {
      color: #b8c5db;
      font-size: 1.3rem;
      max-width: 700px;
      margin: 0 auto 30px;
      line-height: 1.8;
    }

    .journey-quote {
      font-style: italic;
      color: #FFB84D;
      font-size: 1.1rem;
      margin-top: 20px;
      padding: 20px;
      background: rgba(255, 149, 0, 0.05);
      border-radius: 15px;
      border-left: 4px solid #FF9500;
    }

    /* Timeline */
    .timeline {
      position: relative;
      padding: 50px 0;
    }

    .timeline::before {
      content: '';
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      width: 4px;
      height: 100%;
      background: linear-gradient(180deg, #FF9500, #FFB84D);
      border-radius: 2px;
      box-shadow: 0 0 20px rgba(255, 149, 0, 0.5);
    }

    .timeline-item {
      position: relative;
      margin-bottom: 60px;
      width: 100%;
      animation: fadeInUp 0.8s ease;
    }

    .timeline-item:nth-child(even) .timeline-content {
      margin-left: auto;
    }

    .timeline-content {
      width: 45%;
      background: rgba(21, 24, 32, 0.9);
      backdrop-filter: blur(10px);
      padding: 30px;
      border-radius: 20px;
      border: 2px solid rgba(255, 149, 0, 0.3);
      position: relative;
      transition: all 0.4s ease;
    }

    .timeline-content:hover {
      transform: translateY(-10px);
      border-color: #FF9500;
      box-shadow: 0 15px 40px rgba(255, 149, 0, 0.3);
    }

    .timeline-icon {
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, #FF9500, #FFB84D);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 5px solid #1a1d29;
      box-shadow: 0 0 20px rgba(255, 149, 0, 0.6);
      z-index: 10;
    }

    .timeline-icon i {
      font-size: 1.5rem;
      color: #1a1d29;
    }

    .timeline-year {
      display: inline-block;
      background: linear-gradient(135deg, #FF9500, #FFB84D);
      color: #1a1d29;
      padding: 8px 20px;
      border-radius: 20px;
      font-weight: 700;
      font-size: 0.95rem;
      margin-bottom: 15px;
    }

    .timeline-content h3 {
      color: #fff;
      font-size: 1.8rem;
      margin-bottom: 15px;
      font-weight: 600;
    }

    .timeline-content p {
      color: #b8c5db;
      line-height: 1.8;
      font-size: 1rem;
      margin-bottom: 15px;
    }

    .timeline-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 20px;
    }

    .tag {
      background: rgba(255, 149, 0, 0.2);
      color: #FFB84D;
      padding: 6px 15px;
      border-radius: 15px;
      font-size: 0.85rem;
      border: 1px solid rgba(255, 149, 0, 0.3);
    }

    /* Stats Section */
    .stats-section {
      margin-top: 80px;
      padding: 50px 30px;
      background: rgba(255, 149, 0, 0.05);
      border-radius: 30px;
      border: 2px solid rgba(255, 149, 0, 0.2);
      text-align: center;
    }

    .stats-section h2 {
      font-size: 2.5rem;
      color: #FF9500;
      margin-bottom: 40px;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 30px;
      margin-top: 30px;
    }

    .stat-item {
      padding: 30px;
      background: rgba(21, 24, 32, 0.6);
      border-radius: 20px;
      transition: transform 0.3s ease;
    }

    .stat-item:hover {
      transform: scale(1.05);
    }

    .stat-number {
      font-size: 3rem;
      font-weight: 700;
      background: linear-gradient(135deg, #FF9500, #FFB84D);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 10px;
    }

    .stat-label {
      color: #b8c5db;
      font-size: 1.1rem;
    }

    /* Footer Message */
    .footer-message {
      margin-top: 80px;
      text-align: center;
      padding: 40px;
      background: linear-gradient(135deg, rgba(255, 149, 0, 0.1), rgba(255, 184, 77, 0.1));
      border-radius: 25px;
      border: 2px solid rgba(255, 149, 0, 0.3);
    }

    .footer-message h3 {
      font-size: 2rem;
      color: #FF9500;
      margin-bottom: 15px;
    }

    .footer-message p {
      color: #b8c5db;
      font-size: 1.1rem;
      line-height: 1.8;
    }

    /* Animations */
    @keyframes fadeInDown {
      from {
        opacity: 0;
        transform: translateY(-30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Responsive */
    @media (max-width: 768px) {
      header {
        padding: 20px;
        gap: 15px;
        flex-wrap: wrap;
      }

      header a {
        font-size: 0.95rem;
        padding: 8px 15px;
      }

      h1 {
        font-size: 2.5rem;
      }

      .subtitle {
        font-size: 1.1rem;
      }

      .timeline::before {
        left: 30px;
      }

      .timeline-content {
        width: calc(100% - 80px);
        margin-left: 80px !important;
      }

      .timeline-icon {
        left: 30px;
      }

      .stats-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <!-- Animated Background Stars -->
  <div class="stars">
    <div class="star"></div>
    <div class="star"></div>
    <div class="star"></div>
    <div class="star"></div>
    <div class="star"></div>
    <div class="star"></div>
  </div>

  <!-- Header Navigation -->
  <header>
    <a href="/welcome">Home</a>
    <a href="/portfolio">Portfolio</a>
    <a href="/hobby">Hobby</a>
  </header>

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
      <div class="timeline-item">
        <div class="timeline-icon">
          <i class="fas fa-seedling"></i>
        </div>
        <div class="timeline-content">
          <span class="timeline-year">2020</span>
          <h3>Awal Perjalanan</h3>
          <p>
            Masuk ke dunia Software Engineering di Universitas Negeri Makassar. Awalnya masih bingung mau fokus ke mana, 
            tapi rasa penasaran terhadap teknologi membuat aku terus eksplorasi berbagai bidang.
          </p>
          <div class="timeline-tags">
            <span class="tag">New Beginning</span>
            <span class="tag">University</span>
          </div>
        </div>
      </div>

      <div class="timeline-item">
        <div class="timeline-icon">
          <i class="fas fa-lightbulb"></i>
        </div>
        <div class="timeline-content">
          <span class="timeline-year">2021</span>
          <h3>Discovering Passion</h3>
          <p>
            Mulai jatuh cinta dengan UI/UX Design dan Web Development. Belajar HTML, CSS, JavaScript dari nol. 
            Bikin project pertama yang simple tapi bikin excited! Dari sini aku tahu: ini yang aku mau.
          </p>
          <div class="timeline-tags">
            <span class="tag">HTML & CSS</span>
            <span class="tag">First Project</span>
            <span class="tag">UI/UX</span>
          </div>
        </div>
      </div>

      <div class="timeline-item">
        <div class="timeline-icon">
          <i class="fas fa-code"></i>
        </div>
        <div class="timeline-content">
          <span class="timeline-year">2022</span>
          <h3>Building Foundation</h3>
          <p>
            Deep dive ke JavaScript dan mulai belajar framework modern seperti React. Juga eksplorasi backend dengan 
            ASP.NET Core. Banyak error, banyak debugging, tapi setiap bug yang solved adalah achievement kecil yang berharga!
          </p>
          <div class="timeline-tags">
            <span class="tag">JavaScript</span>
            <span class="tag">React</span>
            <span class="tag">ASP.NET</span>
          </div>
        </div>
      </div>

      <div class="timeline-item">
        <div class="timeline-icon">
          <i class="fas fa-users"></i>
        </div>
        <div class="timeline-content">
          <span class="timeline-year">2023</span>
          <h3>Real Projects & Collaboration</h3>
          <p>
            Mulai terlibat dalam project kampus yang lebih kompleks: Sistem Manajemen Karyawan dan Sistem Reservasi Hotel. 
            Belajar kerja tim, Git collaboration, dan pentingnya komunikasi dalam development. Juga mulai serius di Figma untuk design!
          </p>
          <div class="timeline-tags">
            <span class="tag">Team Work</span>
            <span class="tag">Real Projects</span>
            <span class="tag">Figma</span>
          </div>
        </div>
      </div>

      <div class="timeline-item">
        <div class="timeline-icon">
          <i class="fas fa-mountain"></i>
        </div>
        <div class="timeline-content">
          <span class="timeline-year">2024</span>
          <h3>Growth & Balance</h3>
          <p>
            Tahun yang penuh pembelajaran! Selain fokus pada technical skills, aku juga mulai balance life dengan hobi: 
            naik gunung untuk refresh pikiran, gaming untuk relax, dan fotografi untuk melatih creative eye. 
            Work-life balance is real!
          </p>
          <div class="timeline-tags">
            <span class="tag">Full Stack</span>
            <span class="tag">Work-Life Balance</span>
            <span class="tag">Personal Growth</span>
          </div>
        </div>
      </div>

      <div class="timeline-item">
        <div class="timeline-icon">
          <i class="fas fa-rocket"></i>
        </div>
        <div class="timeline-content">
          <span class="timeline-year">2025</span>
          <h3>Moving Forward</h3>
          <p>
            Terus belajar, terus berkembang! Sekarang fokus pada advanced development techniques, cloud computing, 
            dan AI integration. Goal utama: jadi developer yang bisa create impact dan build solutions yang bermanfaat 
            untuk banyak orang. The journey continues! 🚀
          </p>
          <div class="timeline-tags">
            <span class="tag">Advanced Skills</span>
            <span class="tag">Cloud</span>
            <span class="tag">Innovation</span>
          </div>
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
</body>
</html>