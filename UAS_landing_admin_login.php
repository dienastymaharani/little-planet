<?php
// Mulai session supaya kita bisa menyimpan tanda "admin sudah login".
// Harus paling atas, sebelum ada output HTML apa pun.
session_start();

// Ambil $admin_user dan $admin_pass dari config.php (kredensial admin).
include "config.php";

// Kalau admin sudah login, tidak perlu lihat form lagi -> langsung ke dashboard.
if (isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit;
}

$error = "";

// Blok ini hanya jalan kalau form dikirim (method post).
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Ambil isian form. Nama key ($_POST['username']) harus sama persis dengan name="" di form.
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Bandingkan dengan kredensial di config.php. Tidak ada query database di sini,
    // jadi tidak ada risiko SQL injection.
    if ($username === $admin_user && $password === $admin_pass) {
        // Cocok: simpan tanda login di session, lalu pindah ke dashboard.
        $_SESSION['admin'] = true;
        header("Location: admin.php");
        exit;
    } else {
        // Salah: jangan redirect, cukup simpan pesan untuk ditampilkan di bawah.
        $error = "Username atau password salah.";
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Little Planet - Admin Login</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Nunito:wght@400;700&display=swap" />
    <link rel="stylesheet" href="UAS_style.css"/>
  </head>

  <body>
    <header class="header">
      <a class="logo" href="UAS_Landing_Page.html">
        <img src="green_dot.png" alt="">
        <span class="brand">Little Planet</span>
      </a>
    </header>

    <main>
      <div class="form_layout login_layout">
        <!-- Kiri: ilustrasi earth -->
        <div class="login_art">
          <img src="earth.png" alt="">
        </div>

        <!-- Kanan: kartu login (pakai gaya .sign_up yang sudah ada) -->
        <section class="sign_up">
          <h2>Welcome back!</h2>
          <p>Sign in to manage Little Planet.</p>

          <?php
          // Tampilkan pesan error hanya kalau login gagal.
          if ($error != "") { ?>
            <p class="pesan_error"><?php echo htmlspecialchars($error); ?></p>
          <?php } ?>

          <form action="UAS_landing_admin_login.php" method="post">
            <div>
              <label for="username">Username :</label>
              <input type="text" id="username" name="username" required>
            </div>

            <div>
              <label for="password">Password :</label>
              <input type="password" id="password" name="password" required>
            </div>

            <input type="submit" class="btn" value="Sign in">
          </form>
        </section>
      </div>

      <a class="back" href="UAS_Landing_Page.html">← Back to Little Planet</a>
    </main>

    <footer class="footer">
      <p>&copy; Little Planet. Made with a little love.</p>
    </footer>
  </body>
</html>
