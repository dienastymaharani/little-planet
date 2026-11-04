<?php

session_start();
date_default_timezone_set('Asia/Jakarta');


if (!isset($_SESSION['admin'])) {
    header("Location: UAS_landing_admin_login.php");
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
$mode ="";

$data = [
  "id_adopsi" => "",
  "id_adopter" => "",
  "nama" => "",
  "email" => "",
  "no_hp" => "",
  "gender" => "",
  "id_program" => "",
  "kota" => "",
  "tanggal_adopsi" => date("Y-m-d"),
  "alasan" => ""
];

if (isset($_GET['add'])) {
  $mode = "add";
}

if (isset($_GET['edit'])) {
    $mode = "edit";
    $id_edit = (int) $_GET['edit'];
    $q = mysqli_query($conn, "SELECT adopsi.id_adopsi, adopsi.id_adopter, adopsi.id_program,
                                     adopsi.kota, adopsi.tanggal_adopsi, adopsi.alasan,
                                     adopter.nama, adopter.email, adopter.no_hp, adopter.gender
                              FROM adopsi
                              JOIN adopter ON adopsi.id_adopter = adopter.id_adopter
                              WHERE adopsi.id_adopsi = $id_edit");
    $data = mysqli_fetch_assoc($q);
}

$daftar_program = mysqli_query($conn, "SELECT id_program, nama_program FROM program");
$pilihan_gender = ["Female", "Male", "Prefer Not to Tell"];
$pilihan_kota   = ["Jakarta", "Surabaya", "Yogyakarta", "Padang", "Palembang",
                   "Samarinda", "Palangka Raya", "Makassar"];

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

  <body class="halaman_admin">
    <div class="admin_layout">

      <!-- ===== SIDEBAR KIRI ===== -->
      <aside class="sidebar">
        <a class="logo" href="UAS_Landing_Page.html">
          <img src="green_dot.png" alt="">
          <span class="brand">Little Planet</span>
        </a>

        <div>
          <p class="eyebrow">THE GARDEN OFFICE</p>
          <nav class="sidebar_menu">
            <a href="#overview">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
              Overview
            </a>
            <a href="#adopter">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0"/><path d="M16 3.5a4 4 0 0 1 0 9"/><path d="M22 21a7 7 0 0 0-4-6.3"/></svg>
              Adopter
            </a>
          </nav>
        </div>

        <!-- Profil admin: lingkaran berisi huruf pertama username -->
        <div class="profil">
          <span class="avatar"><?php echo htmlspecialchars(strtoupper(substr($admin_user, 0, 1))); ?></span>
          <div>
            <strong><?php echo htmlspecialchars($admin_user); ?></strong>
            <span>Little Planet Admin</span>
          </div>
        </div>

        <a class="sign_out" href="admin_logout.php">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
          Sign out
        </a>
      </aside>

      <!-- ===== ISI KANAN ===== -->
      <main class="admin_main">

        <?php
        // Pesan kecil setelah tambah/edit/hapus. Hanya CEK keberadaan ?added / ?updated / ?deleted,
        // nilainya tidak dicetak, jadi tidak perlu htmlspecialchars.
        if (isset($_GET['updated'])) { ?>
          <p class="pesan_ok">Data berhasil disimpan.</p>
        <?php }
        if (isset($_GET['deleted'])) { ?>
          <p class="pesan_ok">Data berhasil dihapus.</p>
        <?php }
        if (isset($_GET['added'])) { ?>
          <p class="pesan_ok">Data berhasil ditambahkan.</p>
        <?php } ?>

        <!-- target="_blank" = buka di tab baru, supaya dashboard tetap terbuka -->
        <a class="link_kunjungi" href="UAS_Landing_Page.html" target="_blank">Visit Little Planet ↗</a>
        <h1 id="overview">Our growing community</h1>
        <p class="subjudul">Lovely people lending their names to support our work.</p>

        <div class="stat_grid">
          <div class="card">
            <div class="stat_atas">
              <p>People signed up</p>
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0"/><path d="M16 3.5a4 4 0 0 1 0 9"/><path d="M22 21a7 7 0 0 0-4-6.3"/></svg>
            </div>
            <span class="stat_angka"><?php echo $jml_people; ?></span>
          </div>
          <div class="card">
            <div class="stat_atas">
              <p>Active campaign</p>
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-8-5.3-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 5.7-8 11-8 11Z"/></svg>
            </div>
            <span class="stat_angka"><?php echo $jml_program; ?></span>
          </div>
          <div class="card">
            <div class="stat_atas">
              <p>NGO</p>
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 2l4 4-4 4"/><path d="M3 11V9a3 3 0 0 1 3-3h15"/><path d="M7 22l-4-4 4-4"/><path d="M21 13v2a3 3 0 0 1-3 3H3"/></svg>
            </div>
            <span class="stat_angka"><?php echo $jml_ngo; ?></span>
          </div>
          <div class="card">
            <div class="stat_atas">
              <p>Cities</p>
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22V11"/><path d="M12 11c0-4 3-6 7-6 0 4-3 6-7 6Z"/><path d="M12 14c0-3-2-5-6-5 0 3 2 5 6 5Z"/></svg>
            </div>
            <span class="stat_angka"><?php echo $jml_kota; ?></span>
          </div>
        </div>

        <p class="tanggal">Snapshot · <?php echo date("l, d F Y"); ?></p>

        <!-- Kartu besar pembungkus tabel -->
        <section class="tabel_card">
          <div class="tabel_head">
            <h2 id="adopter">Adopter <span class="jumlah"><?php echo $jml_baris; ?> people</span></h2>
            <a class="ikon ikon_tambah" href="UAS_admin_dashboard.php?add=1" title="Tambah data">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M12 8v8M8 12h8"/></svg>
            </a>
          </div>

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
                <td class="kolom_nama"><?php echo htmlspecialchars($row['nama']); ?></td>
                <td class="kolom_email"><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['nama_program']); ?></td>
                <td><?php echo htmlspecialchars($row['nama_ngo']); ?></td>
                <td><?php echo htmlspecialchars((string)$row['kota']); ?></td>
                <td><?php echo htmlspecialchars(date("d M Y", strtotime($row['tanggal_adopsi']))); ?></td>
                <td class="kolom_alasan"><?php echo htmlspecialchars((string)$row['alasan']); ?></td>
                <td class="kolom_aksi">
                  <!-- Edit: link biasa ke UAS_admin_dashboard.php?edit=<id>, modal muncul di bawah -->
                  <a class="ikon" href="UAS_admin_dashboard.php?edit=<?php echo (int)$row['id_adopsi']; ?>" title="Edit">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                  </a>

                  <!-- Hapus: form post ke admin_delete.php.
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
          <p class="tabel_footer">Showing all <?php echo $jml_baris; ?> people</p>
        </section>

      </main>
    </div>
    <?php if ($mode != "") { ?>
<div class="overlay show">
  <div class="modal modal_form">
    <a class="close" href="UAS_admin_dashboard.php">X</a>

    <?php if ($mode == "edit") { ?>
      <h2>Edit adopter</h2>
      <form action="admin_update.php" method="post">
    <?php } else { ?>
      <h2>Add adopter</h2>
      <form action="admin_add.php" method="post">
    <?php } ?>

      <input type="hidden" name="id_adopsi"  value="<?php echo (int)$data['id_adopsi']; ?>">
      <input type="hidden" name="id_adopter" value="<?php echo (int)$data['id_adopter']; ?>">

      <label for="nama">Name *</label>
      <input type="text" id="nama" name="nama" maxlength="100" required
             value="<?php echo htmlspecialchars($data['nama']); ?>">

      <label for="email">Email *</label>
      <input type="email" id="email" name="email" maxlength="50" required
             value="<?php echo htmlspecialchars($data['email']); ?>">

      <label for="no_hp">Phone number *</label>
      <input type="tel" id="no_hp" name="no_hp" maxlength="15" required
             value="<?php echo htmlspecialchars($data['no_hp']); ?>">

      <label for="gender">Gender *</label>
      <select id="gender" name="gender" required>
        <option value="">Choose one</option>
        <?php foreach ($pilihan_gender as $g) { ?>
          <option value="<?php echo $g; ?>" <?php if ($data['gender'] == $g) echo "selected"; ?>>
            <?php echo $g; ?>
          </option>
        <?php } ?>
      </select>

      <label for="id_program">Cause *</label>
      <select id="id_program" name="id_program" required>
        <option value="">Choose a cause</option>
        <?php while ($p = mysqli_fetch_assoc($daftar_program)) { ?>
          <option value="<?php echo (int)$p['id_program']; ?>"
                  <?php if ($data['id_program'] == $p['id_program']) echo "selected"; ?>>
            <?php echo htmlspecialchars($p['nama_program']); ?>
          </option>
        <?php } ?>
      </select>

      <label for="kota">Event location *</label>
      <select id="kota" name="kota" required>
        <option value="">Choose a city</option>
        <?php foreach ($pilihan_kota as $k) { ?>
          <option value="<?php echo $k; ?>" <?php if ($data['kota'] == $k) echo "selected"; ?>>
            <?php echo $k; ?>
          </option>
        <?php } ?>
      </select>

      <label for="tanggal_adopsi">Event date *</label>
      <input type="date" id="tanggal_adopsi" name="tanggal_adopsi" required
             value="<?php echo htmlspecialchars($data['tanggal_adopsi']); ?>">

      <label for="alasan">Reason</label>
      <textarea id="alasan" name="alasan" maxlength="300" rows="3"><?php echo htmlspecialchars((string)$data['alasan']); ?></textarea>

      <button type="submit" class="btn">Save</button>
      <a class="back" href="UAS_admin_dashboard.php">Cancel</a>
    </form>
  </div>
</div>
<?php } ?>
    <footer class="footer">
      <p>&copy; 2026 Little Planet · Made with a little love.</p>
      <p>Demo garden only — no real donations. <a href="#">Privacy</a> · <a href="#">Help</a></p>
    </footer>
  </body>
</html>
