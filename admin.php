<?php
session_start();
include 'config/database.php';

// KONFIGURASI PASSWORD ADMIN (Ubah sesuai keinginan Anda)
$admin_password = "imha123";

// Proses Login & Logout
if (isset($_POST['login'])) {
    if ($_POST['password'] === $admin_password) {
        $_SESSION['is_admin'] = true;
    } else {
        $error_login = "Kata sandi salah. Silakan coba lagi.";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// Proses Hapus Data RSVP
if (isset($_SESSION['is_admin']) && isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    $stmt = $conn->prepare("DELETE FROM rsvp_ucapan WHERE id = ?");
    $stmt->bind_param("i", $id_hapus);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php?msg=deleted");
    exit;
}

// Ambil Data Statistik (jika sudah login)
if (isset($_SESSION['is_admin'])) {
    $total_tamu  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM rsvp_ucapan"))['total'];
    $hadir       = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM rsvp_ucapan WHERE kehadiran='Hadir'"))['total'];
    $tidak_hadir = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM rsvp_ucapan WHERE kehadiran='Tidak Hadir'"))['total'];
    $ragu        = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM rsvp_ucapan WHERE kehadiran='Masih Ragu'"))['total'];

    // Filter Kehadiran
    $filter = isset($_GET['filter']) ? $_GET['filter'] : '';
    if (in_array($filter, ['Hadir', 'Tidak Hadir', 'Masih Ragu'])) {
        $stmt = $conn->prepare("SELECT * FROM rsvp_ucapan WHERE kehadiran = ? ORDER BY tanggal DESC");
        $stmt->bind_param("s", $filter);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $result = mysqli_query($conn, "SELECT * FROM rsvp_ucapan ORDER BY tanggal DESC");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Admin Dashboard — Ayesha &amp; Hamza</title>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&amp;family=Great+Vibes&amp;family=Montserrat:wght@300;400;500;600&amp;display=swap" rel="stylesheet"/>
  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            ivory: '#FFF9F5',
            'blush-soft': '#F8E4E1',
            'blush-rose': '#E8B5B0',
            'champagne-gold': '#C49A5A',
            'gold-light': '#D4AF37',
            'espresso-deep': '#49352F',
            'sage-green': '#849477'
          },
          fontFamily: {
            script: ['"Great Vibes"', 'cursive'],
            serif: ['"Cormorant Garamond"', 'serif'],
            sans: ['"Montserrat"', 'sans-serif']
          },
          boxShadow: {
            'luxury': '0 20px 45px -15px rgba(73, 53, 47, 0.08)',
            'gold-glow': '0 8px 25px -4px rgba(196, 154, 90, 0.35)'
          }
        }
      }
    }
  </script>
  <style>
    .font-cursive { font-family: 'Great Vibes', cursive; }
    .gold-gradient-bg { background: linear-gradient(135deg, #D4AF37 0%, #C49A5A 100%); }
    .bg-floral-pattern {
      background-color: #FFF9F5;
      background-image: radial-gradient(#E8B5B0 0.75px, transparent 0.75px), radial-gradient(#C49A5A 0.5px, #FFF9F5 0.5px);
      background-size: 36px 36px;
      background-position: 0 0, 18px 18px;
    }
  </style>
</head>
<body class="bg-floral-pattern text-espresso-deep font-sans antialiased min-h-screen overflow-x-hidden">

<?php if (!isset($_SESSION['is_admin'])): ?>
  <!-- HALAMAN LOGIN ADMIN -->
  <div class="min-h-screen flex items-center justify-center p-4 sm:p-6">
    <div class="max-w-md w-full bg-white/95 backdrop-blur-md rounded-3xl p-6 sm:p-10 border border-champagne-gold/40 shadow-2xl text-center">
      <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-blush-soft mx-auto flex items-center justify-center text-champagne-gold mb-4 border border-champagne-gold/30">
        <i class="fa-solid fa-lock text-lg sm:text-xl"></i>
      </div>
      <span class="text-xs uppercase tracking-widest text-champagne-gold font-semibold block mb-1">Area Mempelai</span>
      <h1 class="font-cursive text-3xl sm:text-4xl text-espresso-deep mb-6">Ayesha &amp; Hamza</h1>

      <?php if (isset($error_login)): ?>
        <div class="mb-4 p-3 rounded-xl bg-blush-soft border border-blush-rose text-xs text-espresso-deep">
          <?php echo $error_login; ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="space-y-4 sm:space-y-5 text-left">
        <div>
          <label class="block text-xs uppercase tracking-widest text-espresso-deep/80 font-semibold mb-2">Kata Sandi Admin</label>
          <input type="password" name="password" required placeholder="Masukkan kata sandi..." class="w-full px-4 py-3 rounded-xl border border-blush-rose/50 focus:border-champagne-gold focus:ring-1 focus:ring-champagne-gold text-sm bg-ivory">
        </div>
        <button type="submit" name="login" class="w-full py-3.5 rounded-xl gold-gradient-bg text-white text-xs uppercase tracking-widest font-semibold shadow-gold-glow hover:opacity-95 transition-all">
          Masuk ke Dashboard
        </button>
      </form>
      <div class="mt-6 pt-4 border-t border-champagne-gold/20">
        <a href="index.php" class="text-xs text-champagne-gold hover:underline">← Kembali ke Undangan</a>
      </div>
    </div>
  </div>

<?php else: ?>
  <!-- DASHBOARD UTAMA ADMIN -->
  <header class="bg-white/90 backdrop-blur-md border-b border-champagne-gold/25 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 sm:h-20 flex items-center justify-between">
      <div class="flex items-center space-x-2 sm:space-x-3">
        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-blush-soft flex items-center justify-center text-champagne-gold border border-champagne-gold/30 font-serif font-bold text-sm sm:text-base">
          I&amp;R
        </div>
        <div>
          <h1 class="font-serif text-base sm:text-xl font-bold text-espresso-deep leading-none">Dashboard Tamu</h1>
          <span class="text-[10px] sm:text-[11px] uppercase tracking-widest text-champagne-gold">Imha &amp; Reggae</span>
        </div>
      </div>

      <div class="flex items-center space-x-2 sm:space-x-3">
        <a href="index.php" target="_blank" class="px-3 sm:px-4 py-2 rounded-full border border-champagne-gold/50 text-espresso-deep hover:bg-blush-soft/50 text-[11px] sm:text-xs uppercase tracking-wider font-medium transition-colors">
          <i class="fa-solid fa-arrow-up-right-from-square mr-1 text-champagne-gold"></i> <span class="hidden sm:inline">Lihat Web</span>
        </a>
        <a href="?logout=1" class="px-3 sm:px-4 py-2 rounded-full bg-blush-soft text-espresso-deep hover:bg-blush-rose/40 text-[11px] sm:text-xs uppercase tracking-wider font-medium transition-colors">
          Keluar
        </a>
      </div>
    </div>
  </header>

  <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-10">
    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
      <div class="mb-6 p-4 rounded-2xl bg-sage-green/15 border border-sage-green/40 text-espresso-deep text-xs sm:text-sm flex items-center justify-between">
        <span>Data tamu berhasil dihapus dari buku tamu.</span>
        <a href="admin.php" class="text-xs font-semibold underline">Tutup</a>
      </div>
    <?php endif; ?>

    <!-- KARTU STATISTIK -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8 sm:mb-10">
      <div class="bg-white/95 p-4 sm:p-6 rounded-3xl border border-champagne-gold/30 shadow-luxury flex items-center justify-between">
        <div>
          <p class="text-[10px] sm:text-[11px] uppercase tracking-widest text-espresso-deep/60 font-semibold mb-1">Total Respon</p>
          <p class="font-serif text-3xl sm:text-4xl font-bold text-espresso-deep"><?php echo $total_tamu; ?></p>
        </div>
        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-ivory border border-champagne-gold/30 flex items-center justify-center text-champagne-gold text-base sm:text-lg">
          <i class="fa-solid fa-users"></i>
        </div>
      </div>

      <div class="bg-white/95 p-4 sm:p-6 rounded-3xl border border-sage-green/40 shadow-luxury flex items-center justify-between">
        <div>
          <p class="text-[10px] sm:text-[11px] uppercase tracking-widest text-sage-green font-semibold mb-1">Akan Hadir</p>
          <p class="font-serif text-3xl sm:text-4xl font-bold text-espresso-deep"><?php echo $hadir; ?></p>
        </div>
        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-sage-green/15 flex items-center justify-center text-sage-green text-base sm:text-lg">
          <i class="fa-solid fa-check-circle"></i>
        </div>
      </div>

      <div class="bg-white/95 p-4 sm:p-6 rounded-3xl border border-blush-rose/60 shadow-luxury flex items-center justify-between">
        <div>
          <p class="text-[10px] sm:text-[11px] uppercase tracking-widest text-espresso-deep/60 font-semibold mb-1">Tidak Hadir</p>
          <p class="font-serif text-3xl sm:text-4xl font-bold text-espresso-deep"><?php echo $tidak_hadir; ?></p>
        </div>
        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-blush-soft flex items-center justify-center text-espresso-deep/70 text-base sm:text-lg">
          <i class="fa-solid fa-times-circle"></i>
        </div>
      </div>

      <div class="bg-white/95 p-4 sm:p-6 rounded-3xl border border-champagne-gold/30 shadow-luxury flex items-center justify-between">
        <div>
          <p class="text-[10px] sm:text-[11px] uppercase tracking-widest text-champagne-gold font-semibold mb-1">Masih Ragu</p>
          <p class="font-serif text-3xl sm:text-4xl font-bold text-espresso-deep"><?php echo $ragu; ?></p>
        </div>
        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-ivory border border-champagne-gold/30 flex items-center justify-center text-champagne-gold text-base sm:text-lg">
          <i class="fa-solid fa-clock"></i>
        </div>
      </div>
    </div>

    <!-- GENERATOR LINK UNDANGAN KHUSUS TAMU -->
    <div class="bg-white/95 p-6 sm:p-8 rounded-3xl border border-champagne-gold/30 shadow-luxury mb-8 sm:mb-10">
      <div class="flex flex-col lg:flex-row lg:items-end gap-4">
        <div class="flex-1">
          <label class="block text-xs uppercase tracking-widest text-champagne-gold font-semibold mb-2">
            <i class="fa-solid fa-link mr-1"></i> Buat Link Undangan Khusus Tamu
          </label>
          <input type="text" id="guestNameInput" oninput="generateLink()" placeholder="Ketik nama tamu" class="w-full px-4 py-3 rounded-xl border border-blush-rose/50 focus:border-champagne-gold focus:ring-1 focus:ring-champagne-gold text-sm bg-ivory">
        </div>
        <div class="flex-1">
          <label class="block text-xs uppercase tracking-widest text-espresso-deep/60 font-semibold mb-2">Hasil Tautan Siap Sebar</label>
          <input type="text" id="generatedLink" readonly class="w-full px-4 py-3 rounded-xl border border-champagne-gold/30 text-xs sm:text-sm bg-blush-soft/30 text-espresso-deep font-mono">
        </div>
        <button onclick="copyGeneratedLink()" class="w-full lg:w-auto px-6 py-3.5 rounded-xl gold-gradient-bg text-white text-xs uppercase tracking-widest font-semibold shadow-gold-glow hover:opacity-95 transition-all whitespace-nowrap">
          <i class="fa-regular fa-copy mr-1.5"></i> Salin Link
        </button>
      </div>
    </div>

    <!-- TABEL DAFTAR KEHADIRAN & UCAPAN -->
    <div class="bg-white/95 rounded-3xl border border-champagne-gold/30 shadow-luxury overflow-hidden">
      <div class="p-6 sm:p-8 border-b border-champagne-gold/20 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
          <h2 class="font-serif text-xl sm:text-2xl font-bold text-espresso-deep">Daftar Konfirmasi &amp; Ucapan</h2>
          <p class="text-xs text-espresso-deep/60 mt-1">Kelola data kehadiran dan doa restu yang masuk dari tamu undangan.</p>
        </div>

        <!-- Filter & Pencarian -->
        <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3">
          <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Cari nama tamu..." class="px-4 py-2 rounded-full border border-blush-rose/50 text-xs bg-ivory focus:border-champagne-gold focus:ring-1 focus:ring-champagne-gold">
          
          <div class="flex flex-wrap rounded-2xl sm:rounded-full bg-ivory p-1 border border-champagne-gold/30 text-xs justify-center">
            <a href="admin.php" class="px-3 py-1 rounded-full <?php echo $filter === '' ? 'bg-champagne-gold text-white font-medium' : 'text-espresso-deep/70 hover:text-espresso-deep'; ?>">Semua</a>
            <a href="?filter=Hadir" class="px-3 py-1 rounded-full <?php echo $filter === 'Hadir' ? 'bg-sage-green text-white font-medium' : 'text-espresso-deep/70 hover:text-espresso-deep'; ?>">Hadir</a>
            <a href="?filter=Tidak Hadir" class="px-3 py-1 rounded-full <?php echo $filter === 'Tidak Hadir' ? 'bg-blush-rose text-espresso-deep font-medium' : 'text-espresso-deep/70 hover:text-espresso-deep'; ?>">Tidak Hadir</a>
            <a href="?filter=Masih Ragu" class="px-3 py-1 rounded-full <?php echo $filter === 'Masih Ragu' ? 'bg-champagne-gold text-white font-medium' : 'text-espresso-deep/70 hover:text-espresso-deep'; ?>">Ragu</a>
          </div>
        </div>
      </div>

      <!-- Tabel Responsif dengan Scroll Horizontal di HP -->
      <div class="overflow-x-auto w-full">
        <table class="w-full text-left border-collapse text-sm min-w-[700px]" id="guestTable">
          <thead>
            <tr class="bg-blush-soft/40 text-espresso-deep/70 uppercase text-[11px] tracking-widest border-b border-champagne-gold/20">
              <th class="p-4 sm:p-5 font-semibold">Waktu</th>
              <th class="p-4 sm:p-5 font-semibold">Nama Tamu</th>
              <th class="p-4 sm:p-5 font-semibold">Status</th>
              <th class="p-4 sm:p-5 font-semibold">Ucapan &amp; Doa Restu</th>
              <th class="p-4 sm:p-5 font-semibold text-center">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-champagne-gold/15">
            <?php if (mysqli_num_rows($result) > 0): ?>
              <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr class="hover:bg-ivory/80 transition-colors">
                  <td class="p-4 sm:p-5 text-xs text-espresso-deep/60 whitespace-nowrap">
                    <?php echo date('d M Y', strtotime($row['tanggal'])); ?><br>
                    <span class="text-[11px] opacity-75"><?php echo date('H:i', strtotime($row['tanggal'])); ?> WIB</span>
                  </td>
                  <td class="p-4 sm:p-5 font-serif text-base sm:text-lg font-semibold text-espresso-deep whitespace-nowrap">
                    <?php echo htmlspecialchars($row['nama']); ?>
                  </td>
                  <td class="p-4 sm:p-5 whitespace-nowrap">
                    <span class="px-3.5 py-1 rounded-full text-[10px] sm:text-[11px] uppercase tracking-wider font-semibold <?php echo $row['kehadiran'] === 'Hadir' ? 'bg-sage-green/15 text-sage-green' : ($row['kehadiran'] === 'Tidak Hadir' ? 'bg-blush-soft text-espresso-deep/70' : 'bg-ivory border border-champagne-gold/40 text-champagne-gold'); ?>">
                      <?php echo htmlspecialchars($row['kehadiran']); ?>
                    </span>
                  </td>
                  <td class="p-4 sm:p-5 text-espresso-deep/80 leading-relaxed max-w-xs sm:max-w-md text-xs sm:text-sm">
                    <?php echo nl2br(htmlspecialchars($row['pesan'])); ?>
                  </td>
                  <td class="p-4 sm:p-5 text-center whitespace-nowrap">
                    <a href="?hapus=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus ucapan dari <?php echo htmlspecialchars($row['nama']); ?>?');" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blush-soft/70 text-espresso-deep/70 hover:bg-rose-500 hover:text-white transition-colors" title="Hapus Data">
                      <i class="fa-regular fa-trash-can text-xs"></i>
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" class="p-10 text-center text-espresso-deep/50 italic font-serif text-base sm:text-lg">
                  Belum ada data konfirmasi atau ucapan yang ditemukan.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <script>
    // Generator Link Undangan Otomatis
    const baseUrl = window.location.href.replace('admin.php', 'index.php').split('?')[0];
    document.getElementById('generatedLink').value = baseUrl;

    function generateLink() {
      const name = document.getElementById('guestNameInput').value.trim();
      const output = document.getElementById('generatedLink');
      if (name) {
        output.value = baseUrl + '?to=' + encodeURIComponent(name);
      } else {
        output.value = baseUrl;
      }
    }

    function copyGeneratedLink() {
      const linkInput = document.getElementById('generatedLink');
      linkInput.select();
      navigator.clipboard.writeText(linkInput.value);
      alert('Tautan undangan berhasil disalin:\n' + linkInput.value);
    }

    // Pencarian Nama Tamu di Tabel
    function filterTable() {
      const input = document.getElementById('searchInput').value.toLowerCase();
      const rows = document.querySelectorAll('#guestTable tbody tr');
      rows.forEach(row => {
        const nameCell = row.cells[1];
        if (nameCell) {
          const text = nameCell.textContent.toLowerCase();
          row.style.display = text.includes(input) ? '' : 'none';
        }
      });
    }
  </script>
<?php endif; ?>

</body>
</html>