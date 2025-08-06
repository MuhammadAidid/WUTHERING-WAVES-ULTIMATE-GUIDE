<?php
$submitted = false;

$host = 'localhost';
$dbname = 'guide';
$username = 'root';
$password = '';

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($message)) {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, message) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $message);
        $stmt->execute();
        $stmt->close();
        $submitted = true;
    }
}

$conn->close();
?>

<?php include 'partials/header.php'; ?>

<main style="padding: 2rem;">
    <h1>Contact Us</h1>

    <?php if ($submitted): ?>
        <p style="color: green;">Thank you. Your message has been logged.</p>
    <?php endif; ?>

    <form method="POST">
        <label>Name</label><br>
        <input type="text" name="name" required><br><br>

        <label>Message</label><br>
        <textarea name="message" rows="5" required></textarea><br><br>

        <button type="submit">Send</button>
    </form>
</main>

<?php include 'partials/footer.php'; ?>

