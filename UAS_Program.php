<?php include "config.php"; ?>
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
      <li class="active">Choose a cause</li>
      <li>Make it yours</li>
      <li>A little thank you</li>
    </ol>
    <main>
      <section class="intro">
        <h1>Choose one that resonates with you the most</h1>
        <p>Pick a little corner of the planet to care for with our CSR program</p>
      </section>

      <section class="causes">
        <?php
        $sql = "SELECT * FROM program";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
          ?>
          <article class="card">
            <img src="<?php echo $row['gambar']; ?>" alt="">
            <h2><?php echo $row['nama_program']; ?></h2>
            <p><?php echo $row['deskripsi']; ?></p>
            <a class="btn" href="UAS_Form.php?program=<?php echo $row['id_program']; ?>">Choose this cause ↗</a>
          </article>
          <?php
        }
        ?>

      </section>
      
        <a class="back" href="UAS_Landing_Page.html">← Back to Home</a>

    </main>
    <footer class="footer">
      <p>&copy; 2026 Little Planet · Made with a little love.</p>
      <p>Demo garden only — no real donations. 	<a href="UAS_privacy.html">Privacy</a> · <a href="UAS_help.html">Help</a></p>
    </footer>
  </body>
</html>