<?php
session_start();
include "config.php";

$id=(int)$_GET['program'];
$sql="SELECT * FROM program WHERE id_program=$id";
$result=mysqli_query($conn,$sql);
$program=mysqli_fetch_assoc($result);

if (!$program) {
    header("Location: UAS_Program.php");
    exit;
}

$angka1 = rand(1, 9);
$angka2 = rand(1, 9);
$_SESSION['captcha'] = $angka1 + $angka2;

$nama_adopter = "";
if (isset($_GET['success'])) {
    $id_success = (int) $_GET['success'];
    $hasil = mysqli_query($conn, "SELECT nama FROM adopter WHERE id_adopter = $id_success");
    $adopter = mysqli_fetch_assoc($hasil);
    $nama_adopter = $adopter['nama'];
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Little Planet</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Nunito:wght@400;700&display=swap" />
    <link rel="stylesheet" href="UAS_style.css"/>
  </head>

  <body>
    <header class="header">
      <a class="logo" href="UAS_Landing_Page.html">
        <img src="green_dot.png" alt="">
        <span class="brand">Little Planet</span>
      </a>
      
      <a class="pill" href="UAS_landing_admin_login.php">Admin</a>
    </header>

    <ol class="steps">
      <li>Choose a cause</li>
      <li <?php if (!isset($_GET['success'])) echo 'class="active"'; ?>>Make it yours</li>
      <li <?php if (isset($_GET['success'])) echo 'class="active"'; ?>>A little thank you</li>
    </ol>
    <main>
      <section class="intro">
        <h1>LEND US YOUR NAME</h1>
        <p>Be part of elevating lives and making a positive impact on our Little Planet.</p>
      </section>

      <div class="form_layout">
      <aside class=" card cause_card">
        <img src="<?php echo $program['gambar']; ?>" alt="">
        <h2><?php echo $program['nama_program']; ?></h2>
        <p><?php echo nl2br($program['cerita']); ?></p>
      </aside>

      <section class="sign_up">
        <h2>Sign Up Form</h2>
        <form action="UAS_process.php" method="post" id="form_signup">
          <input type="hidden" name="program" value="<?php echo $program['id_program']; ?>">
          <div class="Field_Nama">
            <label for="Nama">Name :</label>
            <input type="text" id="Nama" name="nama" maxlength="50" placeholder="your name" required>
            <p class="pesan_field" id="error_nama"></p>
          </div>

          <div class="email">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" maxlength="50" placeholder="dummy@yourmaildomain.com" required>
          </div>

          <div class="no_hp">
            <label for="no_hp">Phone Number :</label>
            <input type="tel" id="no_hp" name="no_hp" maxlength="15" placeholder="+62XXXXXXXX" required>
            <p class="pesan_field" id="error_hp"></p>
          </div>

          <div class="gender">
            <label for="gender">Gender :</label>
            <select id="gender" name="gender" required>
              <option value="">Choose one</option>
              <option value="Female">Female</option>
              <option value="Male">Male</option>
              <option value="Prefer Not to Tell">Prefer not to tell</option>
            </select>
          </div>

          <div class="kota">
            <label for="kota">Event Location :</label>
            <select name="kota" id="kota" required>
              <option value="">Choose your event location :</option>
              <option value="Jakarta">Jakarta</option>
              <option value="Surabaya">Surabaya</option>
              <option value="Yogyakarta">Yogyakarta</option>
              <option value="Padang">Padang</option>
              <option value="Palembang">Palembang</option>
              <option value="Samarinda">Samarinda</option>
              <option value="Palangka Raya">Palangka Raya</option>
              <option value="Makassar">Makassar</option>
            </select>
            </div>

            <div class="tgl_donasi">
              <label for="tgl_adopsi">Event Date :</label>
              <input type="date" id="tgl_adopsi" name="tanggal_adopsi"
              value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="alasan">
              <label for="alasan">Reason :</label>
              <textarea id="alasan" name="alasan" maxlength="300" rows="3" placeholder="write down your reason here" required></textarea>
            </div>
          <div class="hp_field" aria-hidden="true">
            <label for="website">Website</label>
            <input type="text" id="website" name="website"
                   tabindex="-1" autocomplete="off">
          </div>

          <div class="captcha">
            <label for="captcha">
              Quick check:
              <?php echo $angka1; ?> + <?php echo $angka2; ?> = ?
            </label>
            <input type="number" id="captcha" name="captcha"
                   required>
          </div>

          <div class="ToS">
            <label class="opsi"><input type="checkbox" name="ToS" value="Setuju" required>I agree to the <a href="UAS_privacy.html" target="_blank">Terms & Privacy Policy</a></label><br>
            <label class="opsi"><input type="checkbox" name="newsletter" value="Ya">Send me newsletters and updates on other projects from Little Planet demo</label>
          </div>

          <input type="submit" class="btn" value="Submit Form">
        </form>
       </section>
      </div>

      <a class="back" href="UAS_Program.php">← Back to Cause</a>
    </main>
    <div class="overlay <?php if (isset($_GET['success'])) echo 'show'; ?>">
          <div class="modal modal_thanks">
            <a class="close" href="UAS_Landing_Page.html">X</a>
            <img src="flower_bouquet.png" alt="">
            <p class="kecil">Here's a little digital gift for lending us your name</p>
            <h2>Thanks, <?php echo htmlspecialchars($nama_adopter); ?>!</h2>
            <p>Your name now lives on in <strong><?php echo $program['nama_program']; ?></strong>.</p>
            <a class="btn" href="UAS_Landing_Page.html">Back to our Little Planet →</a>
            <a class="back" href="UAS_Program.php">Explore another cause</a>
          </div>
        </div>
    <footer class="footer">
      <p>&copy; 2026 Little Planet · Made with a little love.</p>
      <p>Demo garden only — no real donations. 	<a href="UAS_privacy.html">Privacy</a> · <a href="UAS_help.html">Help</a></p>
    </footer>
    <script>
      const formSignup = document.getElementById("form_signup");
      const inputNama = document.getElementById("Nama");
      const inputHp = document.getElementById("no_hp");
      const errorNama = document.getElementById("error_nama");
      const errorHp = document.getElementById("error_hp");

      formSignup.addEventListener("submit", function(event) {
        let valid = true;

        errorNama.textContent="";
        errorHp.textContent="";

        if (inputNama.value.trim() === ""){
          errorNama.textContent = "Please write your name.";
          valid = false;
        }

        let nomor = inputHp.value.trim();

        if (nomor.charAt(0) === "+") {
          nomor = nomor.substring(1);
        }

        let semuaAngka = true;
        for (let i = 0; i < nomor.length; i++){
          const huruf = nomor.charAt(i);
          if (huruf < "0" || huruf > "9") {
            semuaAngka = false;
          }
        }

        if (semuaAngka === false) {
          errorHp.textContent = "Phone number can only contain numbers or + at the start.";
          valid = false;
        } else if (nomor.length < 10 || nomor.length >15) {
          errorHp.textContent = "Phone number must be 10 to 15 digits.";
          valid = false;
        }

        if (valid === false) {
          event.preventDefault();
        }
      });
      </script>
  </body>
</html>