<?php
// Buka session untuk membaca tanda login. Harus paling atas.
session_start();

// Penjaga: kalau belum login ($_SESSION['admin'] tidak ada), tendang ke halaman login.
// exit supaya sisa halaman tidak ikut diproses.
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

// Koneksi database ($conn).
include "config.php";

// ---------- 4 angka statistik ----------
// Query ini tidak memakai input user, jadi aman memakai mysqli_query biasa.
// mysqli_fetch_assoc mengambil 1 baris hasil; 'total' adalah nama alias (AS total).
$q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM adopter");
$jml_people = mysqli_fetch_assoc($q)['total'];

$q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM program");
$jml_program = mysqli_fetch_assoc($q)['total'];

$q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM ngo");
$jml_ngo = mysqli_fetch_assoc($q)['total'];

// DISTINCT = hitung kota yang berbeda saja (Jakarta 5x tetap dihitung 1).
$q = mysqli_query($conn, "SELECT COUNT(DISTINCT kota) AS total FROM adopsi");
$jml_kota = mysqli_fetch_assoc($q)['total'];

// ---------- data tabel ----------
// Satu baris = satu adopsi. JOIN menyambung 4 tabel lewat kolom FK-nya.
// ORDER BY ... DESC = terbaru dulu (id_adopsi jadi cadangan kalau waktunya sama).
$sql = "SELECT adopsi.id_adopsi, adopter.nama, adopter.email,
               program.nama_program, ngo.nama_ngo,
               adopsi.kota, adopsi.tanggal_adopsi, adopsi.alasan
        FROM adopsi
        JOIN adopter ON adopsi.id_adopter = adopter.id_adopter
        JOIN program ON adopsi.id_program = program.id_program
        JOIN ngo ON program.id_ngo = ngo.id_ngo
        ORDER BY adopsi.dibuat_pada DESC, adopsi.id_adopsi DESC";
$hasil = mysqli_query($conn, $sql);
$jml_baris = mysqli_num_rows($hasil);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Little Planet - Admin</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Nunito:wght@400;700&display=swap" />
    <link rel="stylesheet" href="UAS_style.css"/>
  </head>

  <body>
    <div class="admin_layout">

      <!-- Sidebar kiri: logo, menu, tombol sign out -->
      <aside class="sidebar">
        <a class="logo" href="UAS_Landing_Page.html">
          <img src="green_dot.png" alt="">
          <span class="brand">Little Planet</span>
        </a>

        <nav class="sidebar_menu">
          <a href="#overview">Overview</a>
          <a href="#people">People</a>
        </nav>

        <a class="pill" href="admin_logout.php">Sign out</a>
      </aside>

      <!-- Isi utama -->
      <main class="admin_main">

        <?php
        // Pesan kecil setelah edit/hapus. Hanya CEK keberadaan ?updated / ?deleted,
        // nilainya tidak dicetak, jadi tidak perlu htmlspecialchars.
        if (isset($_GET['updated'])) { ?>
          <p class="pesan_ok">Data berhasil disimpan.</p>
        <?php }
        if (isset($_GET['deleted'])) { ?>
          <p class="pesan_ok">Data berhasil dihapus.</p>
        <?php } ?>

        <h1 id="overview">Overview</h1>

        <!-- 4 kartu statistik (pakai .card yang sudah ada) -->
        <div class="stat_grid">
          <div class="card">
            <p>People signed up</p>
            <span class="stat_angka"><?php echo $jml_people; ?></span>
          </div>
          <div class="card">
            <p>Active campaign</p>
            <span class="stat_angka"><?php echo $jml_program; ?></span>
          </div>
          <div class="card">
            <p>NGO</p>
            <span class="stat_angka"><?php echo $jml_ngo; ?></span>
          </div>
          <div class="card">
            <p>Cities</p>
            <span class="stat_angka"><?php echo $jml_kota; ?></span>
          </div>
        </div>

        <h2 id="people">Adopter <span class="jumlah">(<?php echo $jml_baris; ?> people)</span></h2>

        <!-- Pembungkus supaya tabel bisa digeser kalau layar sempit -->
        <div class="tabel_wrap">
          <table class="tabel_admin">
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Cause</th>
              <th>NGO</th>
              <th>City</th>
              <th>Adoption date</th>
              <th>Reason</th>
              <th>Action</th>
            </tr>

            <?php
            // Ulangi untuk setiap baris hasil query; $row berisi 1 adopsi.
            // Semua data dari database dibungkus htmlspecialchars() supaya
            // tag HTML/JS yang diketik user tidak dijalankan browser.
            while ($row = mysqli_fetch_assoc($hasil)) { ?>
              <tr>
                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['nama_program']); ?></td>
                <td><?php echo htmlspecialchars($row['nama_ngo']); ?></td>
                <td><?php echo htmlspecialchars((string)$row['kota']); ?></td>
                <td><?php echo htmlspecialchars(date("d M Y", strtotime($row['tanggal_adopsi']))); ?></td>
                <td class="kolom_alasan"><?php echo htmlspecialchars((string)$row['alasan']); ?></td>
                <td class="kolom_aksi">
                  <!-- Edit: link biasa ke admin.php?edit=<id> (modal dibuat di nomor 4) -->
                  <a class="ikon" href="admin.php?edit=<?php echo (int)$row['id_adopsi']; ?>" title="Edit">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                  </a>

                  <!-- Hapus: form post ke admin_delete.php (dibuat di nomor 3).
                       confirm() menampilkan kotak tanya; kalau Cancel -> return false -> form batal terkirim. -->
                  <form method="post" action="admin_delete.php" onsubmit="return confirm('Yakin mau menghapus data ini?');">
                    <input type="hidden" name="id_adopsi" value="<?php echo (int)$row['id_adopsi']; ?>">
                    <button type="submit" class="ikon ikon_hapus" title="Hapus">
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/></svg>
                    </button>
                  </form>
                </td>
              </tr>
            <?php } ?>
          </table>
        </div>

      </main>
    </div>
  </body>
</html>
