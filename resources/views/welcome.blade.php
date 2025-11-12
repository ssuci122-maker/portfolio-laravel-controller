<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome - Suci Ramadhani</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: linear-gradient(135deg, #1a1d29 0%, #2d1b3d 100%);
      color: #ffffff;
      font-family: 'Poppins', sans-serif;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      text-align: center;
      padding: 20px;
      position: relative;
      overflow-x: hidden;
    }

    /* Floating particles background */
    .particles {
      position: absolute;
      width: 100%;
      height: 100%;
      overflow: hidden;
      z-index: 0;
    }

    .particle {
      position: absolute;
      width: 3px;
      height: 3px;
      background: rgba(255, 149, 0, 0.3);
      border-radius: 50%;
      animation: float 15s infinite;
    }

    .particle:nth-child(1) { left: 10%; animation-delay: 0s; }
    .particle:nth-child(2) { left: 25%; animation-delay: 2s; }
    .particle:nth-child(3) { left: 40%; animation-delay: 4s; }
    .particle:nth-child(4) { left: 55%; animation-delay: 1s; }
    .particle:nth-child(5) { left: 70%; animation-delay: 3s; }
    .particle:nth-child(6) { left: 85%; animation-delay: 5s; }

    @keyframes float {
      0% { transform: translateY(100vh) scale(0); opacity: 0; }
      10% { opacity: 1; }
      90% { opacity: 1; }
      100% { transform: translateY(-100vh) scale(1); opacity: 0; }
    }

    .hero {
      max-width: 800px;
      animation: fadeIn 2s ease-in-out;
      position: relative;
      z-index: 1;
    }

    .profile-img {
      width: 180px;
      height: 180px;
      border-radius: 50%;
      object-fit: cover;
      border: 5px solid #FF9500;
      margin-bottom: 25px;
      box-shadow: 0 0 30px rgba(255, 149, 0, 0.6);
      animation: glow 3s infinite alternate, floatProfile 4s ease-in-out infinite;
      transition: transform 0.3s ease;
    }

    .profile-img:hover {
      transform: scale(1.1) rotate(5deg);
    }

    h1 {
      font-size: 3.2rem;
      margin-bottom: 15px;
      background: linear-gradient(135deg, #FF9500, #FFB84D);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: slideDown 1.5s ease-in-out;
      font-weight: 700;
    }

    .tagline {
      font-size: 1.3rem;
      color: #FFB84D;
      margin-bottom: 15px;
      font-weight: 500;
      animation: fadeIn 2s ease-in-out;
    }

    .subtitle {
      font-size: 1.1rem;
      color: #b8c5db;
      margin-bottom: 20px;
      line-height: 1.8;
      animation: fadeIn 2.5s ease-in-out;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }

    .intro-text {
      font-size: 1rem;
      color: #9aa5be;
      margin-bottom: 35px;
      padding: 20px;
      background: rgba(255, 149, 0, 0.05);
      border-radius: 15px;
      border-left: 4px solid #FF9500;
      animation: fadeIn 3s ease-in-out;
    }

    /* Card-style menu buttons */
    .menu-links {
      margin-top: 30px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      max-width: 700px;
      margin-left: auto;
      margin-right: auto;
    }

    .menu-links a {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 25px 20px;
      background: rgba(255, 149, 0, 0.1);
      border: 2px solid #FF9500;
      border-radius: 20px;
      color: #FF9500;
      text-decoration: none;
      font-weight: 600;
      font-size: 1.1rem;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      position: relative;
      overflow: hidden;
    }

    .menu-links a::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 149, 0, 0.3), transparent);
      transition: 0.5s;
    }

    .menu-links a:hover::before {
      left: 100%;
    }

    .menu-links a i {
      font-size: 2rem;
      margin-bottom: 10px;
      transition: transform 0.3s;
    }

    .menu-links a:hover {
      background: linear-gradient(135deg, #FF9500, #FFB84D);
      color: #1a1d29;
      transform: translateY(-5px) scale(1.05);
      box-shadow: 0 10px 30px rgba(255, 149, 0, 0.4);
      border-color: #FFB84D;
    }

    .menu-links a:hover i {
      transform: scale(1.2) rotate(10deg);
    }

    .menu-description {
      font-size: 0.85rem;
      opacity: 0.8;
      margin-top: 5px;
    }

    .socials {
      margin-top: 40px;
      padding-top: 30px;
      border-top: 1px solid rgba(255, 149, 0, 0.2);
    }

    .socials-title {
      font-size: 0.9rem;
      color: #9aa5be;
      margin-bottom: 15px;
      text-transform: uppercase;
      letter-spacing: 2px;
    }

    .socials a {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 50px;
      height: 50px;
      color: #fff;
      margin: 0 8px;
      font-size: 1.4rem;
      background: rgba(255, 149, 0, 0.1);
      border-radius: 50%;
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }

    .socials a:hover {
      color: #1a1d29;
      background: linear-gradient(135deg, #FF9500, #FFB84D);
      transform: translateY(-5px) rotate(360deg);
      border-color: #FFB84D;
      box-shadow: 0 5px 20px rgba(255, 149, 0, 0.4);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideDown {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes glow {
      from { box-shadow: 0 0 20px rgba(255, 149, 0, 0.5); }
      to { box-shadow: 0 0 40px rgba(255, 149, 0, 0.9), 0 0 60px rgba(255, 149, 0, 0.5); }
    }

    @keyframes floatProfile {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-15px); }
    }

    @media (max-width: 768px) {
      h1 { font-size: 2.2rem; }
      .tagline { font-size: 1.1rem; }
      .subtitle { font-size: 1rem; }
      .menu-links { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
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
      <a href="/portfolio">
        <i class="fas fa-briefcase"></i>
        <span>Portfolio</span>
        <span class="menu-description">Lihat karya & proyekku</span>
      </a>
      <a href="/hobby">
        <i class="fas fa-heart"></i>
        <span>Hobby</span>
        <span class="menu-description">Hal yang aku sukai</span>
      </a>
      <a href="/journey">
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
</body>
</html>