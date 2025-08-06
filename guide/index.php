<?php include 'partials/header.php'; ?>

<main style="padding: 2rem;">
  <h1>Wuthering Waves Ultimate Guide</h1>
  <p style="max-width: 600px;">Welcome! Access basic guides and information to help you navigate the Resonance battlefield.</p>

  <section class="nav-links" style="margin-top: 2rem;">
    <ul style="list-style: none; padding: 0;">
      <li><a href="main.php">Launch Dashboard</a></li>
      <li><a href="tierlist.php">Tier List</a></li>
      <li><a href="admin.php">Admin Panel</a></li>
      <li><a href="contact.php">Contact Us</a></li>
    </ul>
  </section>
</main>

<?php include 'partials/footer.php'; ?>
<?php
session_start();

if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>

