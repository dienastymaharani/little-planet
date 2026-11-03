<?php
// Buka session untuk membaca tanda login. Harus paling atas.
session_start();
date_default_timezone_set('Asia/Jakarta');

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

  <body>
    <div class="admin_layout">

      <aside class="sidebar">
        <a class="logo" href="UAS_Landing_Page.html">
          <img src="green_dot.png" alt="">
          <span class="brand">Little Planet</span>
        </a>

        <nav class="sidebar_menu">
          <a href="#overview">Overview</a>
          <a href="#adopter">Adopter</a>
        </nav>

        <div class="profil">
          <strong><?php echo htmlspecialchars($admin_user); ?></strong>
          <span>Little Planet Admin</span>
        </div>

        <a class="pill" href="admin_logout.php">Sign out</a>
      </aside>


      <main class="admin_main">

        <?php
        // Pesan kecil setelah edit/hapus. Hanya CEK keberadaan ?updated / ?deleted,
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

        <h1 id="overview">Overview</h1>
        <p class="tanggal"><?php echo date("l, d F Y"); ?></p>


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

        <div class="tabel_head">
          <h2 id="adopter">Adopter <span class="jumlah">(<?php echo $jml_baris; ?> people)</span></h2>
            <div class="tabel_tombol">
              <a class="ikon" href="admin.php?add=1" title="Tambah data">
               <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
              </a>
            </div>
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
          <p class="tabel_footer">Showing all <?php echo $jml_baris; ?> adoptions</p>
        </div>

      </main>
    </div>
    <?php if ($mode != "") { ?>
<div class="overlay show">
  <div class="modal modal_form">
    <a class="close" href="admin.php">X</a>

    <?php if ($mode == "edit") { ?>
      <h2>Edit adopter</h2>
      <form action="admin_update.php" method="post">
    <?php } else { ?>
      <h2>Add adopter</h2>
      <form action="admin_add.php" method="post">
    <?php } ?>

      <input type="hidden" name="id_adopsi"  value="<?php echo (int)$data['id_adopsi']; ?>">
      <input type="hidden" name="id_adopter" value="<?php echo (int)$data['id_adopter']; ?>">

      <label for="nama">Name</label>
      <input type="text" id="nama" name="nama" maxlength="100" required
             value="<?php echo htmlspecialchars($data['nama']); ?>">

      <label for="email">Email</label>
      <input type="email" id="email" name="email" maxlength="50" required
             value="<?php echo htmlspecialchars($data['email']); ?>">

      <label for="no_hp">Phone number</label>
      <input type="tel" id="no_hp" name="no_hp" maxlength="15" required
             value="<?php echo htmlspecialchars($data['no_hp']); ?>">

      <label for="gender">Gender</label>
      <select id="gender" name="gender" required>
        <option value="">Choose one</option>
        <?php foreach ($pilihan_gender as $g) { ?>
          <option value="<?php echo $g; ?>" <?php if ($data['gender'] == $g) echo "selected"; ?>>
            <?php echo $g; ?>
          </option>
        <?php } ?>
      </select>

      <label for="id_program">Cause</label>
      <select id="id_program" name="id_program" required>
        <option value="">Choose a cause</option>
        <?php while ($p = mysqli_fetch_assoc($daftar_program)) { ?>
          <option value="<?php echo (int)$p['id_program']; ?>"
                  <?php if ($data['id_program'] == $p['id_program']) echo "selected"; ?>>
            <?php echo htmlspecialchars($p['nama_program']); ?>
          </option>
        <?php } ?>
      </select>

      <label for="kota">Event location</label>
      <select id="kota" name="kota" required>
        <option value="">Choose a city</option>
        <?php foreach ($pilihan_kota as $k) { ?>
          <option value="<?php echo $k; ?>" <?php if ($data['kota'] == $k) echo "selected"; ?>>
            <?php echo $k; ?>
          </option>
        <?php } ?>
      </select>

      <label for="tanggal_adopsi">Event date</label>
      <input type="date" id="tanggal_adopsi" name="tanggal_adopsi" required
             value="<?php echo htmlspecialchars($data['tanggal_adopsi']); ?>">

      <label for="alasan">Reason</label>
      <textarea id="alasan" name="alasan" maxlength="300" rows="3"><?php echo htmlspecialchars((string)$data['alasan']); ?></textarea>

      <button type="submit" class="btn">Save</button>
      <a class="back" href="admin.php">Cancel</a>
    </form>
  </div>
</div>
<?php } ?>
    <footer class="footer">
      <p>&copy; Little Planet. Made with a little love.</p>
      <p>Demo garden only — no real donations. <a href="#">Privacy</a> · <a href="#">Help</a></p>
    </footer>
  </body>
</html>
