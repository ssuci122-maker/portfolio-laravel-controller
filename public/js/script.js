// === TOGGLE NAVBAR ON MOBILE ===
const hamburger = document.getElementById('hamburger');
const navMenu = document.getElementById('nav-menu');

if (hamburger && navMenu) {
  hamburger.addEventListener('click', () => {
    navMenu.classList.toggle('show');
  });
}


// === NAVBAR ACTIVE STATE ON CLICK ===
const navLinks = document.querySelectorAll('.nav-menu a');

navLinks.forEach(link => {
  link.addEventListener('click', () => {
    // Tutup menu saat diklik (agar rapi di HP)
    if (navMenu) navMenu.classList.remove('show');

    // Hapus class 'active' dari semua link
    navLinks.forEach(nav => nav.classList.remove('active'));

    // Tambahkan 'active' ke link yang diklik
    link.classList.add('active');
  });
});


// === NAVBAR ACTIVE STATE ON SCROLL ===
const sections = document.querySelectorAll('section');

window.addEventListener('scroll', () => {
  let current = "";

  sections.forEach(section => {
    const sectionTop = section.offsetTop;
    const sectionHeight = section.clientHeight;

    if (scrollY >= sectionTop - sectionHeight / 3) {
      current = section.getAttribute('id');
    }
  });

  navLinks.forEach(link => {
    link.classList.remove('active');
    if (link.getAttribute('href') === '#' + current) {
      link.classList.add('active');
    }
  });
});


// === OPTIONAL: SMOOTH SCROLL EFFECT ===
// (hanya aktif untuk link yang mengarah ke bagian di halaman yang sama, bukan ke halaman lain)
navLinks.forEach(link => {
  link.addEventListener('click', function (e) {
    const href = this.getAttribute('href');

    // Jika link diawali dengan "#" → lakukan smooth scroll
    if (href && href.startsWith('#')) {
      e.preventDefault();
      const targetId = href.substring(1);
      const targetSection = document.getElementById(targetId);

      if (targetSection) {
        window.scrollTo({
          top: targetSection.offsetTop - 60, // jarak offset dari navbar
          behavior: 'smooth'
        });
      }
    }
    // Jika bukan "#" (misal /hobby atau /journey), biarkan link berjalan normal
  });
});
