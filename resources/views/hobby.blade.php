@extends('layouts.app')

@section('title', 'Hobby - Suci Ramadhani')
@section('body-class', 'hobby-page')

@section('content')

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
    <a href="{{ route('welcome') }}">Home</a>
    <a href="{{ route('portfolio') }}">Portfolio</a>
    <a href="{{ route('journey') }}">Journey</a>
</header>

<!-- Main Content -->
<div class="container">

    <!-- Hero Section -->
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
            <div class="icon-wrapper"><i class="fas fa-paint-brush"></i></div>
            <h3>UI/UX Design</h3>
            <p>Menciptakan desain yang indah dan fungsional adalah passionku...</p>
            <span class="hobby-tag">Creative Design</span>
        </div>

        <div class="hobby-card">
            <div class="icon-wrapper"><i class="fas fa-laptop-code"></i></div>
            <h3>Coding Adventures</h3>
            <p>Setiap baris kode adalah petualangan baru!... </p>
            <span class="hobby-tag">Development</span>
        </div>

        <div class="hobby-card">
            <div class="icon-wrapper"><i class="fas fa-camera"></i></div>
            <h3>Photography</h3>
            <p>Menangkap momen lewat lensa kamera...</p>
            <span class="hobby-tag">Visual Arts</span>
        </div>

        <div class="hobby-card">
            <div class="icon-wrapper"><i class="fas fa-book-open"></i></div>
            <h3>Reading & Learning</h3>
            <p>Buku adalah jendela dunia!... </p>
            <span class="hobby-tag">Self Development</span>
        </div>

        <div class="hobby-card">
            <div class="icon-wrapper"><i class="fas fa-music"></i></div>
            <h3>Music Vibes</h3>
            <p>Musik adalah teman setia saat coding atau designing...</p>
            <span class="hobby-tag">Relaxation</span>
        </div>

        <div class="hobby-card">
            <div class="icon-wrapper"><i class="fas fa-mountain"></i></div>
            <h3>Mountain Hiking</h3>
            <p>Naik gunung adalah escapeku dari rutinitas...</p>
            <span class="hobby-tag">Adventure</span>
        </div>

        <div class="hobby-card">
            <div class="icon-wrapper"><i class="fas fa-gamepad"></i></div>
            <h3>Mobile Legends</h3>
            <p>Gaming adalah cara seru untuk refresh otak...</p>
            <span class="hobby-tag">Gaming</span>
        </div>

        <div class="hobby-card">
            <div class="icon-wrapper"><i class="fas fa-coffee"></i></div>
            <h3>Coffee Lover</h3>
            <p>Secangkir kopi adalah ritual pagi yang nggak boleh dilewatkan...</p>
            <span class="hobby-tag">Daily Ritual</span>
        </div>

    </div>

    <!-- Fun Facts Section -->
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

@endsection
