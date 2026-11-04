<?php
// Mulai session supaya kita bisa menyimpan tanda "admin sudah login".
// Harus paling atas, sebelum ada output HTML apa pun.
session_start();

// Ambil $admin_user dan $admin_pass dari config.php (kredensial admin).
include "config.php";

// Kalau admin sudah login, tidak perlu lihat form lagi -> langsung ke dashboard.
if (isset($_SESSION['admin'])) {
    header("Location: UAS_admin_dashboard.php");
    exit;
}

$error = "";

// Blok ini hanya jalan kalau form dikirim (method post).
if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $admin_user && $password === $admin_pass) {
        $_SESSION['admin'] = true; //admin yang udah login kesimpen


      if (isset($_POST['ingat'])) {  
        setcookie("ingat_admin", $username, time() + (86400 * 30), "/"); // 86400 detik = 1 hari);
    } else {
        // Kalau tidak dicentang, hapus cookie kalau ada.
        setcookie("ingat_admin", "", time() - 3600, "/");
    }

    // Langsung ke dashboard.
    header("Location: UAS_admin_dashboard.php");
    exit;
    } else {
        $error = "username atau password salah.";
    }
}

    $ingat_user = "";
    if (isset($_COOKIE['ingat_admin'])) {
        $ingat_user = $_COOKIE['ingat_admin'];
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

  <body class="halaman_login">
    <header class="header">
      <a class="logo" href="UAS_Landing_Page.html">
        <img src="green_dot.png" alt="">
        <span class="brand">Little Planet</span>
      </a>
      <a class="link_kembali" href="UAS_Landing_Page.html">← Back to Little Planet</a>
    </header>

    <main>
      <div class="form_layout login_layout">
        <div class= "login_art">
          <p class="eyebrow">THE PEOPLE BEHIND THE GOOD</p>
          <h1>Good day, <br>little planet caretakers!</h1>

          <div class="login_ilustrasi">
        <img class="awan awan_kiri" src="cloud.png" alt="">
        <img class="awan awan_kanan" src="cloud.png" alt="">
        <img class="earth_login" src="lush_earth.png" alt="">
          </div>
        </div>

        <!-- KOTAK LOGIN -->
        <section class="sign_up">
          <span class="badge"> LITTLE PLANET HERO</span>
          <h2>Welcome back!</h2>
          <p>Sign in to see the lovely people helping communities and nature together.</p>

          <?php
          if ($error != "") { ?>
            <p class="pesan_error"><?php echo htmlspecialchars($error); ?></p>
          <?php } ?>

           <form action="UAS_landing_admin_login.php" method="post">
            <div>
              <label for="username">Username</label>
              <input type="text" id="username" name="username" required
                     value="<?php echo htmlspecialchars($ingat_user); ?>">
            </div>

            <div>
              <label for="password">Password</label>
              <!-- pembungkus supaya tombol mata bisa ditaruh di dalam kotak input -->
              <div class="kolom_password">
                <input type="password" id="password" name="password" required>
                <!-- type="button" WAJIB: kalau nggak, klik mata = form terkirim -->
                <button type="button" id="tombol_mata" class="tombol_mata" title="Show password">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
              </div>
            </div>

            <div>
              <label class="opsi">
                <input type="checkbox" name="ingat" value="1" <?php if ($ingat_user != "") echo "checked"; ?>>
                Remember me
              </label>
            </div>

            <input type="submit" class="btn" value="Sign in →">
          </form>
          <br>
          <p class="catatan_login">For authorized team members only.</p>
          
        </section>
      </div>    

    </main>

    <footer class="footer">
      <p>&copy; 2026 Little Planet · Made with a little love.</p>
    </footer>
      <script>
    const tombolMata = document.getElementById("tombol_mata");
    const inputPassword = document.getElementById("password");
    tombolMata.addEventListener("click", function() {
      if (inputPassword.type === "password") {
        inputPassword.type = "text";
        tombolMata.title = "Hide password";
        tombolMata.classList.add("terlihat");
      } else {
        inputPassword.type = "password";
        tombolMata.title = "Show password";
        tombolMata.classList.remove("terlihat");
      }
    });
  </script>
  </body>
</html>
