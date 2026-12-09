<?php
// 1. Panggil koneksi database
include 'config/database.php';

// 2. Ambil nama tamu dari parameter URL (contoh: index.php?to=Budi+Santoso)
$nama_tamu = isset($_GET['to']) ? htmlspecialchars(trim($_GET['to'])) : '';

// 3. Proses penyimpanan data RSVP & Ucapan ke MySQL
$status_kirim = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_rsvp'])) {
    $nama      = trim($_POST['name']);
    $kehadiran = trim($_POST['attendance']);
    $pesan     = trim($_POST['notes']);

    if (!empty($nama) && !empty($kehadiran)) {
        $stmt = $conn->prepare("INSERT INTO rsvp_ucapan (nama, kehadiran, pesan) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $kehadiran, $pesan);
        
        if ($stmt->execute()) {
            $status_kirim = 'success';
        } else {
            $status_kirim = 'error';
        }
        $stmt->close();
    }
}

// 4. Ambil seluruh ucapan tamu dari database untuk ditampilkan
$query_ucapan = mysqli_query($conn, "SELECT * FROM rsvp_ucapan ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Ayesha &amp; Hamza — Pernikahan Kami</title>

  <link rel="icon" type="image/png" href="assets/img/favicon.png" />
  <meta property="og:title" content="The Wedding of Ayesha & Hamza" />
  <meta property="og:description" content="Sabtu, 24 Oktober 2026 • Paviliun Rumah Kaca. Kami mengundang Anda untuk merayakan hari bahagia kami." />
  <meta property="og:image" content="https://domain-anda.infinityfreeapp.com/assets/img/thumbnail-wa.jpg" />
  <meta property="og:type" content="website" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,400&amp;family=Great+Vibes&amp;family=Montserrat:wght@300;400;500;600&amp;family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&amp;family=Poppins:wght@300;400;500&amp;display=swap" rel="stylesheet"/>
  <!-- FontAwesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <!-- Tailwind CSS v3 -->
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            ivory: '#FFF9F5',
            'ivory-pure': '#FFFFFF',
            'blush-soft': '#F8E4E1',
            'blush-light': '#FDF1F0',
            'blush-rose': '#E8B5B0',
            'champagne-gold': '#C49A5A',
            'gold-light': '#D4AF37',
            'espresso-deep': '#49352F',
            'sage-green': '#849477'
          },
          fontFamily: {
            script: ['"Great Vibes"', 'cursive'],
            serif: ['"Cormorant Garamond"', 'serif'],
            display: ['"Playfair Display"', 'serif'],
            sans: ['"Montserrat"', '"Poppins"', 'sans-serif']
          },
          boxShadow: {
            'luxury': '0 20px 45px -15px rgba(73, 53, 47, 0.08)',
            'gold-glow': '0 8px 25px -4px rgba(196, 154, 90, 0.35)',
            'card-soft': '0 12px 30px -10px rgba(232, 181, 176, 0.25)'
          }
        }
      }
    }
  </script>
  <style>

    /* Efek Kelopak Bunga Berjatuhan */
.petal {
  position: fixed;
  top: -10%;
  z-index: 35;
  pointer-events: none;
  border-radius: 150% 0 150% 0;
  opacity: 0.65;
  animation: fall linear forwards;
}

@keyframes fall {
  0% {
    transform: translateY(0) rotate(0deg) translateX(0);
    opacity: 0.75;
  }
  50% {
    transform: translateY(50vh) rotate(180deg) translateX(25px);
  }
  100% {
    transform: translateY(110vh) rotate(360deg) translateX(-20px);
    opacity: 0;
  }
}
    .font-cursive { font-family: 'Great Vibes', cursive; }
    .letter-spacing-widest-plus { letter-spacing: 0.25em; }
    .gold-shimmer-text {
      background: linear-gradient(135deg, #49352F 0%, #C49A5A 50%, #49352F 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .gold-gradient-bg {
      background: linear-gradient(135deg, #D4AF37 0%, #C49A5A 100%);
    }
    .arch-frame { border-radius: 260px 260px 30px 30px; }
    .polaroid-tilt {
      transform: rotate(-2deg);
      transition: transform 0.4s ease, box-shadow 0.4s ease;
    }
    .polaroid-tilt:hover { transform: rotate(0deg) scale(1.02); }
    .bg-floral-pattern {
      background-color: #FFF9F5;
      background-image: radial-gradient(#E8B5B0 0.75px, transparent 0.75px), radial-gradient(#C49A5A 0.5px, #FFF9F5 0.5px);
      background-size: 36px 36px;
      background-position: 0 0, 18px 18px;
    }
  </style>
</head>
<body class="bg-ivory text-espresso-deep font-sans antialiased selection:bg-blush-rose selection:text-white">

  <!-- AUDIO LATAR BELAKANG -->
  <audio id="weddingSong" loop preload="auto">
      <source src="assets/audio/lagu_undangan_nikah.mp3" type="audio/mpeg">
  </audio>

  <!-- SAMPUL PEMBUKA / COVER -->
  <div id="coverSection" class="fixed inset-0 z-50 flex flex-col items-center justify-center text-center p-6 bg-cover bg-center transition-all duration-1000" style="background-image: linear-gradient(rgba(255, 249, 245, 0.95), rgba(255, 249, 245, 0.95)), url('https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=1200&q=80');">
      <div class="relative z-10 max-w-md w-full border border-champagne-gold/40 p-8 rounded-3xl bg-white/95 backdrop-blur-md shadow-2xl">
          <span class="text-xs uppercase tracking-widest text-champagne-gold font-semibold mb-2 block">Pernikahan Kami</span>
          <h1 class="font-cursive text-5xl text-espresso-deep mb-2">Imha &amp; Reggae</h1>
          <p class="text-xs uppercase tracking-widest text-espresso-deep/60 mb-6">Sabtu, 24 Oktober 2026</p>
          
          <div class="border-t border-b border-champagne-gold/20 py-4 my-4 bg-blush-soft/30 rounded-xl">
              <p class="text-xs text-espresso-deep/70 mb-1">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
              <h2 class="text-espresso-deep font-serif text-2xl font-semibold tracking-wide truncate px-2">
                  <?php echo !empty($nama_tamu) ? $nama_tamu : 'Tamu Undangan'; ?>
              </h2>
          </div>

          <p class="text-xs text-espresso-deep/70 italic mb-6">"Tanpa mengurangi rasa hormat, kami mengundang Anda untuk hadir dan merayakan hari bahagia kami."</p>

          <button onclick="openInvitation()" class="w-full py-3.5 px-6 gold-gradient-bg text-white font-medium text-xs tracking-widest uppercase rounded-xl shadow-gold-glow hover:opacity-95 transition-all flex items-center justify-center gap-2 group">
              <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M12 12v7"></path></svg>
              <span>Buka Undangan</span>
          </button>
      </div>
  </div>

  <!-- TOMBOL KONTROL MUSIK MELAYANG -->
  <button id="musicToggle" onclick="toggleMusic()" class="fixed bottom-6 right-6 z-40 bg-white border border-champagne-gold text-champagne-gold w-12 h-12 rounded-full shadow-lg hidden items-center justify-center hover:bg-champagne-gold hover:text-white transition-all transform hover:scale-110">
      <i class="fa-solid fa-music animate-spin"></i>
  </button>

  <!-- NAVBAR UTAMA -->
  <header class="fixed top-0 left-0 right-0 z-40 bg-[#FFF9F5]/90 backdrop-blur-md border-b border-[#C49A5A]/25 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
      <a class="flex items-center space-x-3 group" href="#">
        <svg class="w-8 h-8 text-champagne-gold transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24">
          <circle cx="8" cy="12" r="5"></circle>
          <circle cx="16" cy="12" r="5"></circle>
          <path d="M12 9v1"></path>
          <path d="M12 14v1"></path>
        </svg>
        <span class="font-cursive text-3xl text-espresso-deep font-normal pt-1">Imha &amp; Reggae</span>  
      </a>
      <nav class="hidden md:flex items-center space-x-9 text-xs tracking-widest uppercase font-medium text-espresso-deep/80">
        <a class="relative hover:text-champagne-gold transition-colors py-1 group" href="#hero">Beranda</a>
        <a class="relative hover:text-champagne-gold transition-colors py-1 group" href="#our-story">Kisah Kami</a>
        <a class="relative hover:text-champagne-gold transition-colors py-1 group" href="#wedding-details">Acara</a>
        <a class="relative hover:text-champagne-gold transition-colors py-1 group" href="#gallery">Galeri</a>
        <a class="relative hover:text-champagne-gold transition-colors py-1 group" href="#gifts">Amplop Digital</a>
        <a class="relative hover:text-champagne-gold transition-colors py-1 group" href="#rsvp">RSVP</a>
      </nav>
      <div class="flex items-center space-x-4">
        <a class="gold-gradient-bg text-white text-xs uppercase tracking-wider font-medium px-5 py-2.5 rounded-full shadow-gold-glow hover:opacity-95 transition-all flex items-center space-x-2" href="#rsvp">
          <span>Konfirmasi</span>
        </a>
      </div>
    </div>
  </header>

  <main>
    <!-- HERO SECTION -->
    <section class="relative min-h-screen pt-28 pb-16 flex items-center overflow-hidden bg-floral-pattern" id="hero">
      <div class="absolute -top-10 -left-10 w-96 h-96 bg-blush-soft/50 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute top-1/2 -right-20 w-[30rem] h-[30rem] bg-blush-light rounded-full blur-3xl pointer-events-none"></div>
      <div class="max-w-7xl mx-auto px-6 w-full relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
          <div class="lg:col-span-5 flex flex-col justify-center text-center lg:text-left pt-6 lg:pt-0">
            <?php if (!empty($nama_tamu)): ?>
              <div class="mb-4 inline-block lg:self-start px-4 py-1.5 rounded-full bg-blush-soft/80 border border-champagne-gold/30">
                <span class="text-xs text-espresso-deep/80 font-sans">Kepada Yth. <strong class="text-espresso-deep font-semibold"><?php echo $nama_tamu; ?></strong></span>
              </div>
            <?php endif; ?>
            <div class="inline-flex items-center justify-center lg:justify-start space-x-3 mb-5">
              <span class="w-8 h-[1px] bg-champagne-gold"></span>
              <span class="text-xs uppercase tracking-widest text-champagne-gold font-medium font-sans">Bersama Keluarga Tercinta</span>
              <span class="w-8 h-[1px] bg-champagne-gold"></span>
            </div>
            <h1 class="font-cursive text-6xl md:text-7xl lg:text-8xl text-espresso-deep leading-none mb-6 gold-shimmer-text">
              Irma Suryani &amp; Azlansah Sarabiti
            </h1>
            <p class="font-serif text-xl md:text-2xl text-espresso-deep/80 italic font-light max-w-lg mx-auto lg:mx-0 mb-8 leading-relaxed">
              Mengundang Bapak/Ibu/Saudara/i untuk merayakan awal kebahagiaan abadi kami.
            </p>
            <div class="bg-white/80 backdrop-blur-sm border border-[#C49A5A]/30 rounded-2xl p-5 mb-8 shadow-luxury max-w-md mx-auto lg:mx-0">
              <div class="flex items-center space-x-3 text-sm text-espresso-deep font-sans mb-3">
                <span class="p-2 rounded-full bg-blush-soft text-champagne-gold">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                  </svg>
                </span>
                <span class="font-serif text-lg font-semibold tracking-wide">Sabtu, 24 Oktober 2026</span>
              </div>
              <div class="flex items-center space-x-3 text-sm text-espresso-deep/80 font-sans">
                <span class="p-2 rounded-full bg-blush-soft text-champagne-gold">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                    <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                  </svg>
                </span>
                <span class="font-light">The Grand Glasshouse Pavilion, Lake Como, Italia</span>
              </div>
            </div>
            <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
              <a class="w-full sm:w-auto text-center px-8 py-3.5 rounded-full gold-gradient-bg text-white text-xs uppercase tracking-widest font-medium shadow-gold-glow hover:scale-105 transition-transform flex items-center justify-center space-x-2" href="#rsvp">
                <span>Konfirmasi Kehadiran</span>
              </a>
              <a class="w-full sm:w-auto text-center px-8 py-3.5 rounded-full border border-champagne-gold/60 text-espresso-deep hover:bg-blush-soft/50 text-xs uppercase tracking-widest font-medium transition-colors" href="#wedding-details">
                Jadwal Acara
              </a>
            </div>
          </div>

          <div class="lg:col-span-7 flex justify-center items-center relative">
            <div class="absolute -top-6 -right-6 z-20 text-champagne-gold/70 hidden sm:block pointer-events-none">
              <svg fill="none" height="120" stroke="currentColor" stroke-width="1.2" viewBox="0 0 100 100" width="120">
                <path d="M10,90 Q50,90 80,60 Q90,50 90,10"></path>
                <circle cx="75" cy="40" fill="#E8B5B0" r="3"></circle>
                <circle cx="85" cy="25" fill="#C49A5A" r="4"></circle>
                <path d="M60,75 C70,65 75,55 70,45" stroke="#849477" stroke-width="1.5"></path>
                <path d="M40,85 C55,80 65,70 65,60" stroke="#849477" stroke-width="1.5"></path>
              </svg>
            </div>
            <div class="relative p-3.5 bg-white/90 rounded-[270px_270px_40px_40px] shadow-2xl border border-champagne-gold/40">
              <div class="overflow-hidden arch-frame w-[320px] sm:w-[420px] md:w-[480px] lg:w-[500px] h-[480px] sm:h-[600px] lg:h-[640px] relative">
                <img alt="Foto Prewedding Ayesha dan Hamza" class="w-full h-full object-cover object-center transform hover:scale-105 transition-transform duration-1000 ease-out" src="assets/img/home.jpeg"/>
                <div class="absolute inset-0 bg-gradient-to-t from-espresso-deep/30 via-transparent to-transparent pointer-events-none"></div>
              </div>
              <div class="absolute -bottom-5 -left-4 sm:left-4 bg-white/95 backdrop-blur-md p-4 rounded-2xl border border-champagne-gold/30 shadow-luxury flex items-center space-x-3 max-w-xs">
                <div class="w-10 h-10 rounded-full bg-blush-soft flex items-center justify-center text-champagne-gold flex-shrink-0">
                  <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"></path>
                  </svg>
                </div>
                <div>
                  <p class="text-[11px] uppercase tracking-widest text-champagne-gold font-semibold">Ikatan Suci</p>
                  <p class="font-serif text-sm text-espresso-deep font-semibold">Cinta, Kasih &amp; Kesetiaan</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- COUNTDOWN SECTION -->
    <section class="relative py-20 bg-blush-soft/60 border-y border-champagne-gold/20" id="countdown">
      <div class="max-w-5xl mx-auto px-6 text-center relative z-10">
        <span class="text-xs uppercase tracking-widest-plus text-champagne-gold font-medium mb-3 block font-sans">
          Menuju Hari Bahagia
        </span>
        <h2 class="font-serif text-3xl md:text-5xl text-espresso-deep font-semibold mb-3 tracking-wide">
          Hitung Mundur Acara
        </h2>
        <div class="flex items-center justify-center space-x-3 mb-10 text-champagne-gold">
          <span class="w-12 h-[1px] bg-champagne-gold/40"></span>
          <svg class="w-4 h-4 text-champagne-gold fill-current" viewBox="0 0 24 24">
            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"></path>
          </svg>
          <span class="w-12 h-[1px] bg-champagne-gold/40"></span>
        </div>
        <div class="bg-white/80 backdrop-blur-md rounded-3xl p-6 md:p-10 shadow-luxury border border-[#C49A5A]/30">
          <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-0 md:divide-x md:divide-[#C49A5A]/25">
            <div class="flex flex-col items-center px-4 py-2">
              <span class="font-serif text-5xl md:text-6xl text-espresso-deep font-bold tracking-tight" id="timer-days">00</span>
              <span class="text-xs tracking-widest uppercase font-medium text-champagne-gold mt-2">Hari</span>
            </div>
            <div class="flex flex-col items-center px-4 py-2">
              <span class="font-serif text-5xl md:text-6xl text-espresso-deep font-bold tracking-tight" id="timer-hours">00</span>
              <span class="text-xs tracking-widest uppercase font-medium text-champagne-gold mt-2">Jam</span>
            </div>
            <div class="flex flex-col items-center px-4 py-2">
              <span class="font-serif text-5xl md:text-6xl text-espresso-deep font-bold tracking-tight" id="timer-minutes">00</span>
              <span class="text-xs tracking-widest uppercase font-medium text-champagne-gold mt-2">Menit</span>
            </div>
            <div class="flex flex-col items-center px-4 py-2">
              <span class="font-serif text-5xl md:text-6xl text-espresso-deep font-bold tracking-tight" id="timer-seconds">00</span>
              <span class="text-xs tracking-widest uppercase font-medium text-champagne-gold mt-2">Detik</span>
            </div>
          </div>
        </div>

        <a href="https://calendar.google.com/calendar/render?action=TEMPLATE&text=Pernikahan+Ayesha+%26+Hamza&dates=20261024T030000Z/20261024T140000Z&details=Merayakan+hari+bahagia+Ayesha+%26+Hamza&location=Paviliun+Rumah+Kaca" target="_blank" class="inline-flex items-center gap-2 px-6 py-2.5 mt-6 rounded-full border border-champagne-gold text-champagne-gold hover:bg-champagne-gold hover:text-white transition-all text-xs uppercase tracking-widest font-semibold">
          <i class="fa-regular fa-calendar-plus"></i>
          <span>Simpan ke Google Calendar</span>
        </a>
        
      </div>
    </section>

    <!-- OUR STORY SECTION -->
    <section class="py-24 bg-ivory-pure relative" id="our-story">
      <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
          <div class="lg:col-span-6 flex justify-center">
            <div class="relative max-w-md w-full">
              <div class="absolute inset-0 bg-blush-rose/30 rounded-3xl blur-2xl transform rotate-3"></div>
              <div class="relative bg-white p-5 pb-8 rounded-2xl shadow-2xl border border-blush-rose/40 polaroid-tilt">
                <div class="overflow-hidden rounded-xl aspect-square mb-5 border border-ivory">
                  <img alt="Cincin Pernikahan" class="w-full h-full object-cover object-center transform hover:scale-105 transition-transform duration-700" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBjPW2csN4xAXnDENUduhlgIDELp9P1vbt4kyPRfafUJnBLcfAntYZ6Uxb1-xjDhvFsF-ugZoaElcBfWjTCTQbvAWZDEL491hJvFbftefZTqWTn-rA3_7rF9HUs-6KN07mySs9OnA1jj2TNVVmJXZXR8u6VTn62NC_qZowQ_jELQpzJysqVsgeiYksbeGLCCaYt5lXJnDbpxfsXzsCHNBss_NLYJT7Vgw6mTeazjHI"/>
                </div>
                <div class="text-center">
                  <p class="font-cursive text-3xl text-espresso-deep mb-1">Janji Abadi Kami</p>
                  <p class="text-xs uppercase tracking-widest text-champagne-gold font-medium">Oktober 2026</p>
                </div>
              </div>
            </div>
          </div>
          <div class="lg:col-span-6 text-center lg:text-left">
            <div class="inline-flex items-center space-x-2 text-xs uppercase tracking-widest text-champagne-gold font-medium mb-3">
              <svg class="w-4 h-4 text-champagne-gold" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"></path>
              </svg>
              <span>Kisah Kami</span>
            </div>
            <h2 class="font-cursive text-5xl md:text-6xl text-espresso-deep mb-6">
              Perjalanan Cinta
            </h2>
            <p class="font-serif text-xl md:text-2xl text-espresso-deep font-normal italic leading-relaxed mb-6">
              "Berawal dari pertemuan tak terduga hingga mengikat janji suci di bawah langit berbintang. Setiap langkah membawa kami pada momen penyatuan ini."
            </p>
            <p class="text-sm md:text-base text-espresso-deep/75 leading-relaxed font-sans mb-8">
              Kami dipertemukan dalam sebuah sore yang hangat, di mana secangkir kopi membawa obrolan panjang penuh tawa dan impian. Bersama, kami belajar arti kesabaran dan keharmonisan. Di bawah matahari terbenam, Azlansah Sarabiti melamar Irma Suryani untuk menyatukan dua jiwa selamanya.
            </p>
            <div class="grid grid-cols-2 gap-4 mb-8 text-left">
              <div class="border-l-2 border-champagne-gold/60 pl-4 py-1">
                <p class="text-xs uppercase tracking-wider text-champagne-gold font-semibold">Pertama Bertemu</p>
                <p class="font-serif text-lg text-espresso-deep font-medium">14 April 2021</p>
              </div>
              <div class="border-l-2 border-champagne-gold/60 pl-4 py-1">
                <p class="text-xs uppercase tracking-wider text-champagne-gold font-semibold">Lamaran</p>
                <p class="font-serif text-lg text-espresso-deep font-medium">18 September 2025</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- WEDDING DETAILS SECTION -->
    <section class="py-24 bg-floral-pattern relative" id="wedding-details">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto mb-16">
          <span class="text-xs uppercase tracking-widest text-champagne-gold font-medium block mb-2 font-sans">
            Panduan Acara
          </span>
          <h2 class="font-serif text-4xl md:text-5xl text-espresso-deep font-semibold mb-4">
            Detail Pernikahan
          </h2>
          <p class="font-serif italic text-lg text-espresso-deep/70">
            Bergabunglah bersama kami dalam hari penuh kebahagiaan, ikrar suci, dan jamuan hangat.
          </p>
          <div class="w-16 h-[1.5px] bg-champagne-gold mx-auto mt-4"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
          <!-- Akad -->
          <div class="bg-white/90 backdrop-blur-sm rounded-3xl p-8 border border-champagne-gold/30 shadow-luxury flex flex-col justify-between text-center relative hover:-translate-y-1.5 transition-transform duration-300">
            <div class="mb-6">
              <div class="w-16 h-16 rounded-full bg-blush-soft mx-auto flex items-center justify-center text-champagne-gold mb-6 border border-champagne-gold/20">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24">
                  <circle cx="8" cy="12" r="5"></circle>
                  <circle cx="16" cy="12" r="5"></circle>
                  <path d="M12 9v1"></path>
                </svg>
              </div>
              <span class="text-[11px] uppercase tracking-widest text-champagne-gold font-semibold">Bagian Satu</span>
              <h3 class="font-serif text-2xl text-espresso-deep font-semibold mt-1 mb-3">Akad Nikah</h3>
              <div class="space-y-1.5 text-espresso-deep/80 text-sm font-sans mb-4">
                <p class="font-serif text-base font-semibold text-espresso-deep">Sabtu, 24 Oktober 2026</p>
                <p class="text-champagne-gold font-medium">10:00 - 11:30 WIB</p>
                <p class="italic text-xs text-espresso-deep/60">Pemberkatan &amp; Ijab Kabul</p>
              </div>
              <p class="text-xs text-espresso-deep/70 leading-relaxed font-sans border-t border-blush-soft pt-4 mt-4">
                Harap hadir 15 menit sebelum acara dimulai untuk kelancaran prosesi akad.
              </p>
            </div>
            <div class="pt-4 border-t border-champagne-gold/20">
              <span class="inline-block px-3 py-1 bg-blush-soft text-champagne-gold rounded-full text-xs font-medium">
                Main Chapel Lawn
              </span>
            </div>
          </div>

          <!-- Lokasi Utama -->
          <div class="bg-white/95 backdrop-blur-sm rounded-3xl p-8 border-2 border-champagne-gold/50 shadow-luxury flex flex-col justify-between text-center relative hover:-translate-y-1.5 transition-transform duration-300 transform md:-translate-y-2">
            <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-champagne-gold text-white text-[10px] tracking-widest uppercase font-semibold py-1 px-4 rounded-full shadow-sm">
              Lokasi Utama
            </div>
            <div class="mb-6 pt-2">
              <div class="w-16 h-16 rounded-full bg-blush-soft mx-auto flex items-center justify-center text-champagne-gold mb-6 border border-champagne-gold/20">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"></path>
                  <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"></path>
                </svg>
              </div>
              <span class="text-[11px] uppercase tracking-widest text-champagne-gold font-semibold">Tempat</span>
              <h3 class="font-serif text-2xl text-espresso-deep font-semibold mt-1 mb-3"></h3>
              <div class="space-y-1.5 text-espresso-deep/80 text-sm font-sans mb-4">
                <p class="font-serif text-base font-semibold text-espresso-deep">Pusat Desa</p>
                <p class="text-champagne-gold font-medium">Bareng, kec.Buyasuri, kab.Lembata</p>
                <p class="italic text-xs text-espresso-deep/60">Jamuan Makan & Ramah Tamah</p>
              </div>
              <p class="text-xs text-espresso-deep/70 leading-relaxed font-sans border-t border-blush-soft pt-4 mt-4">
                Terletak di pusat desa Bareng tepatnya di Alang Ayak.
              </p>
            </div>
            <div class="pt-4 border-t border-champagne-gold/20">
              <a class="text-xs font-semibold uppercase tracking-wider text-champagne-gold hover:text-espresso-deep transition-colors inline-flex items-center space-x-1" href="https://maps.google.com/?q=Lake+Como+Italy" target="_blank">
                <span>Lihat di Google Maps</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
              </a>
            </div>
          </div>

          <!-- Resepsi -->
          <div class="bg-white/90 backdrop-blur-sm rounded-3xl p-8 border border-champagne-gold/30 shadow-luxury flex flex-col justify-between text-center relative hover:-translate-y-1.5 transition-transform duration-300">
            <div class="mb-6">
              <div class="w-16 h-16 rounded-full bg-blush-soft mx-auto flex items-center justify-center text-champagne-gold mb-6 border border-champagne-gold/20">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24">
                  <path d="M8 22h8"></path>
                  <path d="M12 15v7"></path>
                  <path d="M7 3l1.5 8.5a4 4 0 0 0 7 0L17 3H7z"></path>
                  <line x1="7" x2="17" y1="7" y2="7"></line>
                </svg>
              </div>
              <span class="text-[11px] uppercase tracking-widest text-champagne-gold font-semibold">Bagian Dua</span>
              <h3 class="font-serif text-2xl text-espresso-deep font-semibold mt-1 mb-3">Resepsi Pernikahan</h3>
              <div class="space-y-1.5 text-espresso-deep/80 text-sm font-sans mb-4">
                <p class="font-serif text-base font-semibold text-espresso-deep">Sabtu, 24 October 2026</p>
                <p class="text-champagne-gold font-medium">18:30 WIB - Selesai</p>
                <p class="italic text-xs text-espresso-deep/60">Jamuan Makan &amp; Ramah Tamah</p>
              </div>
              <p class="text-xs text-espresso-deep/70 leading-relaxed font-sans border-t border-blush-soft pt-4 mt-4">
                Dress Code: Formal Black Tie &amp; Nuansa Pastel Champagne. Diiringi musik orkestra.
              </p>
            </div>
            <div class="pt-4 border-t border-champagne-gold/20">
              <span class="inline-block px-3 py-1 bg-blush-soft text-champagne-gold rounded-full text-xs font-medium">
                Grand Ballroom &amp; Terrace
              </span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- GALLERY SECTION (POLAROID STYLE) -->
    <section class="py-24 bg-ivory-pure relative" id="gallery">
      <div class="max-w-6xl mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto mb-16">
          <span class="text-xs uppercase tracking-widest text-champagne-gold font-medium block mb-2 font-sans">
            Momen Berharga
          </span>
          <h2 class="font-serif text-4xl md:text-5xl text-espresso-deep font-semibold mb-4">
            Galeri Kenangan
          </h2>
          <p class="font-serif italic text-lg text-espresso-deep/70">
            Beberapa potongan kisah indah dalam perjalanan cinta kami berdua.
          </p>
          <div class="w-16 h-[1.5px] bg-champagne-gold mx-auto mt-4"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <!-- Foto 1 -->
          <div class="bg-white p-4 pb-6 rounded-2xl shadow-xl border border-blush-rose/40 polaroid-tilt">
            <div class="overflow-hidden rounded-xl aspect-[4/5] mb-4 bg-ivory">
              <img src="assets/img/galeri1.jpeg" alt="Galeri 1" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
            </div>
            <div class="text-center">
              <p class="font-cursive text-2xl text-espresso-deep">First Date</p>
              <p class="text-[10px] uppercase tracking-widest text-champagne-gold">April 2021</p>
            </div>
          </div>

          <!-- Foto 2 -->
          <div class="bg-white p-4 pb-6 rounded-2xl shadow-xl border border-blush-rose/40 polaroid-tilt" style="transform: rotate(2deg);">
            <div class="overflow-hidden rounded-xl aspect-[4/5] mb-4 bg-ivory">
              <img src="assets/img/galeri2.jpeg" alt="Galeri 2" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
            </div>
            <div class="text-center">
              <p class="font-cursive text-2xl text-espresso-deep">The Engagement</p>
              <p class="text-[10px] uppercase tracking-widest text-champagne-gold">September 2025</p>
            </div>
          </div>

          <!-- Foto 3 -->
          <div class="bg-white p-4 pb-6 rounded-2xl shadow-xl border border-blush-rose/40 polaroid-tilt">
            <div class="overflow-hidden rounded-xl aspect-[4/5] mb-4 bg-ivory">
              <img src="assets/img/galeri3.jpeg" alt="Galeri 3" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
            </div>
            <div class="text-center">
              <p class="font-cursive text-2xl text-espresso-deep">Forever Together</p>
              <p class="text-[10px] uppercase tracking-widest text-champagne-gold">October 2026</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- DIGITAL ENVELOPE / WEDDING GIFT -->
    <section class="py-24 bg-floral-pattern relative" id="gifts">
      <div class="max-w-4xl mx-auto px-6 text-center">
        <span class="text-xs uppercase tracking-widest text-champagne-gold font-medium block mb-2">Amplop Digital</span>
        <h2 class="font-serif text-4xl text-espresso-deep font-semibold mb-4">Kirim Hadiah</h2>
        <p class="font-serif italic text-espresso-deep/70 max-w-lg mx-auto mb-12">
            Doa restu Anda merupakan karunia terindah bagi kami. Namun jika Anda ingin mengirimkan tanda kasih, dapat melalui tautan rekening di bawah ini:
        </p>

        <div class="grid md:grid-cols-2 gap-8">
            <!-- Rekening BCA -->
            <div class="bg-white border border-champagne-gold/30 p-8 rounded-3xl shadow-luxury relative">
                <div class="w-12 h-12 bg-blush-soft rounded-full flex items-center justify-center text-champagne-gold mx-auto mb-4 font-bold text-lg">BCA</div>
                <h3 class="font-serif text-xl font-semibold text-espresso-deep mb-1">Bank Central Asia (BCA)</h3>
                <p class="text-sm text-espresso-deep/70 mb-4 font-mono font-medium">1234567890</p>
                <p class="text-xs text-espresso-deep/60 mb-6">Irma Suryani</p>
                <button onclick="navigator.clipboard.writeText('1234567890'); alert('Nomor rekening berhasil disalin!');" class="px-6 py-2.5 rounded-full border border-champagne-gold text-champagne-gold hover:bg-champagne-gold hover:text-white transition-all text-xs uppercase tracking-widest font-semibold">
                    Salin Nomor Rekening
                </button>
            </div>

            <!-- Rekening Mandiri -->
            <div class="bg-white border border-champagne-gold/30 p-8 rounded-3xl shadow-luxury relative">
                <div class="w-12 h-12 bg-blush-soft rounded-full flex items-center justify-center text-champagne-gold mx-auto mb-4 font-bold text-lg">M</div>
                <h3 class="font-serif text-xl font-semibold text-espresso-deep mb-1">Bank Mandiri</h3>
                <p class="text-sm text-espresso-deep/70 mb-4 font-mono font-medium">0987654321</p>
                <p class="text-xs text-espresso-deep/60 mb-6">Azlansah Sarabiti</p>
                <button onclick="navigator.clipboard.writeText('0987654321'); alert('Nomor rekening berhasil disalin!');" class="px-6 py-2.5 rounded-full border border-champagne-gold text-champagne-gold hover:bg-champagne-gold hover:text-white transition-all text-xs uppercase tracking-widest font-semibold">
                    Salin Nomor Rekening
                </button>
            </div>
        </div>
      </div>
    </section>

    <!-- RSVP & GUESTBOOK SECTION -->
    <section class="py-24 bg-blush-soft/70 relative" id="rsvp">
      <div class="max-w-5xl mx-auto px-6">
        <div class="bg-white rounded-3xl shadow-2xl border border-blush-rose/50 overflow-hidden mb-16">
          <div class="grid grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-5 bg-gradient-to-br from-[#FFF9F5] to-blush-soft p-10 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-champagne-gold/20 text-center lg:text-left">
              <div>
                <span class="text-xs tracking-widest-plus uppercase text-champagne-gold font-semibold block mb-3 font-sans">
                  Undangan Kehormatan
                </span>
                <h3 class="font-serif text-3xl md:text-4xl text-espresso-deep font-semibold mb-4">
                  Konfirmasi Kehadiran
                </h3>
                <p class="text-espresso-deep/75 text-sm leading-relaxed mb-6 font-sans">
                  Kehadiran serta doa restu Anda adalah kebahagiaan besar bagi kami. Mohon isi konfirmasi kehadiran sebelum <strong>1 Oktober 2026</strong>.
                </p>
              </div>
              <div class="pt-8">
                <div class="flex items-center justify-center lg:justify-start space-x-2 text-champagne-gold mb-2">
                  <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"></path>
                  </svg>
                  <span class="text-xs uppercase tracking-widest font-semibold text-espresso-deep/70">Dengan Cinta</span>
                </div>
                <p class="font-cursive text-4xl text-espresso-deep">Imha &amp; Reggae</p>
              </div>
            </div>

            <div class="lg:col-span-7 p-8 md:p-12 bg-white">
              <div class="mb-8">
                <h2 class="font-cursive text-5xl text-espresso-deep mb-2">RSVP</h2>
                <p class="text-xs tracking-widest uppercase text-champagne-gold font-medium font-sans">
                  Isi formulir di bawah ini untuk konfirmasi.
                </p>
              </div>

              <?php if ($status_kirim === 'success'): ?>
                <div class="mb-6 p-4 rounded-xl bg-sage-green/15 border border-sage-green/40 text-espresso-deep text-sm">
                  Terima kasih! Konfirmasi kehadiran dan ucapan Anda berhasil disimpan.
                </div>
              <?php elseif ($status_kirim === 'error'): ?>
                <div class="mb-6 p-4 rounded-xl bg-blush-soft border border-blush-rose text-espresso-deep text-sm">
                  Maaf, terjadi kesalahan saat menyimpan data. Silakan coba lagi.
                </div>
              <?php endif; ?>

              <form action="#rsvp" class="space-y-6" method="POST">
                <div>
                  <label class="block text-xs uppercase tracking-widest text-espresso-deep/80 font-semibold mb-2 font-sans" for="full-name">
                    Nama Lengkap *
                  </label>
                  <input class="w-full px-4 py-3 rounded-xl border border-blush-rose/50 focus:border-champagne-gold focus:ring-1 focus:ring-champagne-gold text-espresso-deep text-sm bg-ivory placeholder-espresso-deep/40 transition-colors" id="full-name" name="name" placeholder="Masukkan Nama Anda" required="" type="text" value="<?php echo $nama_tamu; ?>"/>
                </div>
                <div>
                  <label class="block text-xs uppercase tracking-widest text-espresso-deep/80 font-semibold mb-2 font-sans" for="attendance">
                    Konfirmasi Kehadiran *
                  </label>
                  <select class="w-full px-4 py-3 rounded-xl border border-blush-rose/50 focus:border-champagne-gold focus:ring-1 focus:ring-champagne-gold text-espresso-deep text-sm bg-ivory transition-colors" id="attendance" name="attendance" required="">
                    <option disabled="" selected="" value="">Pilih status kehadiran</option>
                    <option value="Hadir">Hadir (Akan datang merayakan)</option>
                    <option value="Tidak Hadir">Tidak Hadir (Berhalangan hadir)</option>
                    <option value="Masih Ragu">Masih Ragu (Akan dikonfirmasi lagi)</option>
                  </select>
                </div>
                <div>
                  <label class="block text-xs uppercase tracking-widest text-espresso-deep/80 font-semibold mb-2 font-sans" for="dietary-notes">
                    Ucapan &amp; Doa Restu
                  </label>
                  <textarea class="w-full px-4 py-3 rounded-xl border border-blush-rose/50 focus:border-champagne-gold focus:ring-1 focus:ring-champagne-gold text-espresso-deep text-sm bg-ivory placeholder-espresso-deep/40 transition-colors" id="dietary-notes" name="notes" placeholder="Tuliskan doa terbaik untuk mempelai..." required="" rows="3"></textarea>
                </div>
                <div>
                  <button class="w-full py-4 rounded-xl gold-gradient-bg text-white font-sans text-xs uppercase tracking-widest font-semibold shadow-gold-glow hover:opacity-95 hover:shadow-lg transition-all flex items-center justify-center space-x-2" name="submit_rsvp" type="submit">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                    </svg>
                    <span>Kirim RSVP</span>
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- FOOTER -->
  <footer class="bg-ivory border-t border-[#C49A5A]/30 py-16 text-espresso-deep relative overflow-hidden">
    <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
      <div class="mb-4 inline-flex items-center justify-center w-16 h-16 rounded-full border border-champagne-gold/40 bg-white/80 shadow-sm text-champagne-gold">
        <span class="font-serif text-2xl font-bold tracking-tighter">I&amp;R</span>
      </div>
      <p class="font-cursive text-4xl text-espresso-deep mb-3">Imha &amp; Reggae</p>
      <p class="text-xs uppercase tracking-widest text-champagne-gold font-medium mb-6 font-sans">
        24 Oktober 2026 • Bareng, Alang ayak
      </p>
      <div class="inline-block bg-white px-6 py-2 rounded-full border border-champagne-gold/30 mb-8 shadow-sm">
        <span class="font-serif text-lg text-champagne-gold font-medium tracking-wide">#PernikahanImhaReggae</span>
      </div>
      <div class="text-[11px] text-espresso-deep/60 uppercase tracking-widest font-sans">
        &copy; 2026 Imha &amp; Reggae. All Rights Reserved.
      </div>
    </div>
  </footer>

  <!-- SCRIPT KONTROL MUSIK & COUNTDOWN -->
  <script>
    // Countdown Timer
    (function initWeddingCountdown() {
      const weddingDate = new Date('October 24, 2026 10:00:00').getTime();
      const daysEl = document.getElementById('timer-days');
      const hoursEl = document.getElementById('timer-hours');
      const minutesEl = document.getElementById('timer-minutes');
      const secondsEl = document.getElementById('timer-seconds');

      function updateCountdown() {
        const now = new Date().getTime();
        const difference = weddingDate - now;

        if (difference > 0) {
          const days = Math.floor(difference / (1000 * 60 * 60 * 24));
          const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
          const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
          const seconds = Math.floor((difference % (1000 * 60)) / 1000);

          if (daysEl) daysEl.textContent = days;
          if (hoursEl) hoursEl.textContent = hours < 10 ? '0' + hours : hours;
          if (minutesEl) minutesEl.textContent = minutes < 10 ? '0' + minutes : minutes;
          if (secondsEl) secondsEl.textContent = seconds < 10 ? '0' + seconds : seconds;
        }
      }

      updateCountdown();
      setInterval(updateCountdown, 1000);
    })();

    // Music & Cover Control
    const song = document.getElementById('weddingSong');
    const cover = document.getElementById('coverSection');
    const musicToggleBtn = document.getElementById('musicToggle');
    let isPlaying = false;

    function openInvitation() {
        cover.style.transform = 'translateY(-100%)';
        cover.style.opacity = '0';
        setTimeout(() => {
            cover.style.display = 'none';
        }, 1000);
        
        musicToggleBtn.classList.remove('hidden');
        musicToggleBtn.classList.add('flex');
        
        song.play().then(() => {
            isPlaying = true;
        }).catch(error => {
            console.log("Autoplay dicegah oleh browser:", error);
        });
    }

    function toggleMusic() {
        if (isPlaying) {
            song.pause();
            isPlaying = false;
            musicToggleBtn.innerHTML = '<i class="fa-solid fa-music text-espresso-deep/40"></i>';
        } else {
            song.play();
            isPlaying = true;
            musicToggleBtn.innerHTML = '<i class="fa-solid fa-music animate-spin"></i>';
        }
    }
    // Animasi Kelopak Bunga Berjatuhan (Blush Rose & Champagne Gold)
function createPetal() {
  const petal = document.createElement('div');
  petal.classList.add('petal');

  // Ukuran acak yang lembut (8px - 16px)
  const size = Math.random() * 8 + 8;
  petal.style.width = size + 'px';
  petal.style.height = size + 'px';

  // Posisi horizontal acak
  petal.style.left = Math.random() * 100 + 'vw';

  // Warna selaras tema (Blush Rose, Soft Pink, Champagne Gold)
  const colors = ['#E8B5B0', '#F4C2C2', '#D4AF37', '#F8E4E1'];
  petal.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];

  // Durasi jatuh perlahan (6 - 11 detik)
  const duration = Math.random() * 5 + 6;
  petal.style.animationDuration = duration + 's';

  document.body.appendChild(petal);

  // Hapus elemen setelah selesai jatuh agar memori browser tetap ringan
  setTimeout(() => {
    petal.remove();
  }, duration * 1000);
}

// Munculkan kelopak bunga baru setiap 500 milidetik
setInterval(createPetal, 500);
  </script>
</body>
</html>