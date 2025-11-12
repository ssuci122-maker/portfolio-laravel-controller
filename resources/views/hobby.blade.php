<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hobby - Suci Ramadhani</title>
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
    }

    /* Animated Background */
    .bg-animation {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
      overflow: hidden;
    }

    .float-icon {
      position: absolute;
      font-size: 2rem;
      opacity: 0.1;
      animation: float 20s infinite;
      color: #FF9500;
    }

    .float-icon:nth-child(1) { top: 10%; left: 10%; animation-delay: 0s; }
    .float-icon:nth-child(2) { top: 20%; right: 15%; animation-delay: 2s; }
    .float-icon:nth-child(3) { top: 60%; left: 20%; animation-delay: 4s; }
    .float-icon:nth-child(4) { bottom: 20%; right: 10%; animation-delay: 1s; }
    .float-icon:nth-child(5) { top: 80%; left: 50%; animation-delay: 3s; }

    @keyframes float {
      0%, 100% { transform: translateY(0) rotate(0deg); }
      25% { transform: translateY(-30px) rotate(5deg); }
      50% { transform: translateY(-60px) rotate(-5deg); }
      75% { transform: translateY(-30px) rotate(3deg); }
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

    /* Main Content */
    .container {
      position: relative;
      z-index: 1;
      max-width: 1200px;
      margin: 0 auto;
      padding: 60px 20px;
    }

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

    .intro {
      color: #b8c5db;
      font-size: 1.3rem;
      max-width: 700px;
      margin: 0 auto 20px;
      line-height: 1.8;
    }

    .subtitle-emoji {
      font-size: 1.5rem;
      margin-top: 15px;
    }

    /* Hobby Grid */
    .hobby-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
      margin-top: 60px;
    }

    .hobby-card {
      background: rgba(21, 24, 32, 0.8);
      backdrop-filter: blur(10px);
      padding: 40px 30px;
      border-radius: 25px;
      border: 2px solid transparent;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      position: relative;
      overflow: hidden;
      cursor: pointer;
    }

    .hobby-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(255, 149, 0, 0.1), rgba(255, 184, 77, 0.1));
      opacity: 0;
      transition: opacity 0.4s ease;
    }

    .hobby-card:hover::before {
      opacity: 1;
    }

    .hobby-card:hover {
      transform: translateY(-15px) scale(1.03);
      border-color: #FF9500;
      box-shadow: 0 20px 40px rgba(255, 149, 0, 0.3);
    }

    .icon-wrapper {
      width: 80px;
      height: 80px;
      margin: 0 auto 25px;
      background: linear-gradient(135deg, #FF9500, #FFB84D);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.4s ease;
      position: relative;
      z-index: 1;
    }

    .hobby-card:hover .icon-wrapper {
      transform: rotate(360deg) scale(1.1);
      box-shadow: 0 0 30px rgba(255, 149, 0, 0.6);
    }

    .icon-wrapper i {
      font-size: 2.5rem;
      color: #1a1d29;
    }

    .hobby-card h3 {
      font-size: 1.6rem;
      color: #fff;
      margin-bottom: 15px;
      font-weight: 600;
      position: relative;
      z-index: 1;
    }

    .hobby-card p {
      color: #a8b2d1;
      font-size: 1rem;
      line-height: 1.7;
      position: relative;
      z-index: 1;
    }

    .hobby-tag {
      display: inline-block;
      margin-top: 15px;
      padding: 8px 20px;
      background: rgba(255, 149, 0, 0.2);
      border-radius: 20px;
      font-size: 0.85rem;
      color: #FFB84D;
      font-weight: 600;
      border: 1px solid rgba(255, 149, 0, 0.3);
    }

    /* Fun Facts Section */
    .fun-facts {
      margin-top: 80px;
      text-align: center;
      padding: 50px 30px;
      background: rgba(255, 149, 0, 0.05);
      border-radius: 30px;
      border: 2px solid rgba(255, 149, 0, 0.2);
    }

    .fun-facts h2 {
      font-size: 2.5rem;
      color: #FF9500;
      margin-bottom: 30px;
    }

    .facts-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 30px;
      margin-top: 40px;
    }

    .fact-item {
      padding: 25px;
      background: rgba(21, 24, 32, 0.6);
      border-radius: 20px;
      transition: transform 0.3s ease;
    }

    .fact-item:hover {
      transform: scale(1.05);
    }

    .fact-item .emoji {
      font-size: 3rem;
      margin-bottom: 15px;
      display: block;
    }

    .fact-item h4 {
      color: #FFB84D;
      margin-bottom: 10px;
      font-size: 1.2rem;
    }

    .fact-item p {
      color: #b8c5db;
      font-size: 0.95rem;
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

      .intro {
        font-size: 1.1rem;
      }

      .hobby-grid {
        grid-template-columns: 1fr;
      }

      .facts-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <!-- Animated Background -->
  <div class="bg-animation">
    <i class="fas fa-paint-brush float-icon"></i>
    <i class="fas fa-laptop-code float-icon"></i>
    <i class="fas fa-camera float-icon"></i>
    <i class="fas fa-music float-icon"></i>
    <i class="fas fa-book float-icon"></i>
  </div>

  <!-- Header Navigation -->
  <header>
    <a href="/welcome">Home</a>
    <a href="/portfolio">Portfolio</a>
    <a href="/journey">Journey</a>
  </header>

  <!-- Main Content -->
  <div class="container">
    <div class="hero-section">
      <h1>✨ Things I Love Doing ✨</h1>
      <p class="intro">
        Ini adalah ruang di mana aku berbagi tentang passion dan hal-hal yang membuat hidupku lebih berwarna. 
        Setiap hobi punya cerita dan makna tersendiri buatku!
      </p>
      <p class="subtitle-emoji">💛 🎨 📸 💻 📚</p>
    </div>

    <!-- Hobby Cards -->
    <div class="hobby-grid">
      <div class="hobby-card">
        <div class="icon-wrapper">
          <i class="fas fa-paint-brush"></i>
        </div>
        <h3>UI/UX Design</h3>
        <p>
          Menciptakan desain yang indah dan fungsional adalah passionku. Dari wireframe hingga prototype di Figma, 
          setiap pixel punya tujuan dan cerita. Aku percaya bahwa desain yang baik bisa mengubah cara orang berinteraksi dengan teknologi.
        </p>
        <span class="hobby-tag">Creative Design</span>
      </div>

      <div class="hobby-card">
        <div class="icon-wrapper">
          <i class="fas fa-laptop-code"></i>
        </div>
        <h3>Coding Adventures</h3>
        <p>
          Setiap baris kode adalah petualangan baru! Aku suka eksplorasi framework baru, membuat animasi web yang smooth, 
          dan memecahkan bug yang challenging. Ada kepuasan tersendiri saat kode akhirnya berjalan sempurna.
        </p>
        <span class="hobby-tag">Development</span>
      </div>

      <div class="hobby-card">
        <div class="icon-wrapper">
          <i class="fas fa-camera"></i>
        </div>
        <h3>Photography</h3>
        <p>
          Menangkap momen lewat lensa kamera adalah cara aku mengabadikan keindahan. Dari golden hour hingga street photography, 
          setiap foto punya cerita yang ingin aku sampaikan. Komposisi dan lighting adalah seni yang terus aku pelajari.
        </p>
        <span class="hobby-tag">Visual Arts</span>
      </div>

      <div class="hobby-card">
        <div class="icon-wrapper">
          <i class="fas fa-book-open"></i>
        </div>
        <h3>Reading & Learning</h3>
        <p>
          Buku adalah jendela dunia! Aku suka membaca tentang teknologi terkini, pengembangan diri, dan design thinking. 
          Setiap buku membuka perspektif baru dan menginspirasi project-project kreatif selanjutnya.
        </p>
        <span class="hobby-tag">Self Development</span>
      </div>

      <div class="hobby-card">
        <div class="icon-wrapper">
          <i class="fas fa-music"></i>
        </div>
        <h3>Music Vibes</h3>
        <p>
          Musik adalah teman setia saat coding atau designing. Dari lo-fi beats hingga indie pop, playlist yang tepat bisa 
          boost produktivitas dan mood. Kadang aku juga suka nge-jam dengan gitar di waktu senggang.
        </p>
        <span class="hobby-tag">Relaxation</span>
      </div>

      <div class="hobby-card">
        <div class="icon-wrapper">
          <i class="fas fa-mountain"></i>
        </div>
        <h3>Mountain Hiking</h3>
        <p>
          Naik gunung adalah escapeku dari rutinitas! Mendaki, menikmati pemandangan alam, dan merasakan udara segar di puncak 
          adalah pengalaman yang nggak tergantikan. Setiap pendakian mengajarkan tentang kesabaran dan kegigihan.
        </p>
        <span class="hobby-tag">Adventure</span>
      </div>

      <div class="hobby-card">
        <div class="icon-wrapper">
          <i class="fas fa-gamepad"></i>
        </div>
        <h3>Mobile Legends</h3>
        <p>
          Gaming adalah cara seru untuk refresh otak! Main Mobile Legends bareng teman-teman sambil strategize dan push rank 
          itu seru banget. Dari mage hingga marksman, setiap hero punya playstyle yang unik dan challenging.
        </p>
        <span class="hobby-tag">Gaming</span>
      </div>

      <div class="hobby-card">
        <div class="icon-wrapper">
          <i class="fas fa-coffee"></i>
        </div>
        <h3>Coffee Lover</h3>
        <p>
          Secangkir kopi adalah ritual pagi yang nggak boleh dilewatkan! Dari espresso hingga cold brew, 
          aku suka eksplorasi berbagai jenis kopi. Kopi bukan cuma minuman, tapi juga sumber inspirasi dan energi.
        </p>
        <span class="hobby-tag">Daily Ritual</span>
      </div>
    </div>

    <!-- Fun Facts -->
    <div class="fun-facts">
      <h2>🎯 Fun Facts About Me</h2>
      <div class="facts-grid">
        <div class="fact-item">
          <span class="emoji">⏰</span>
          <h4>Night Owl</h4>
          <p>Paling produktif coding di malam hari dengan segelas kopi</p>
        </div>
        <div class="fact-item">
          <span class="emoji">🎨</span>
          <h4>Color Palette</h4>
          <p>Orange & Purple adalah kombinasi warna favoritku</p>
        </div>
        <div class="fact-item">
          <span class="emoji">💡</span>
          <h4>Idea Collector</h4>
          <p>Selalu bawa notes untuk mencatat ide-ide random</p>
        </div>
        <div class="fact-item">
          <span class="emoji">🚀</span>
          <h4>Tech Enthusiast</h4>
          <p>Selalu excited dengan teknologi dan framework baru</p>
        </div>
      </div>
    </div>
  </div>
</body>
</html>