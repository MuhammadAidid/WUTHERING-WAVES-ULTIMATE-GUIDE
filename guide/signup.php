<?php
$servername = "localhost";
$username = "root";       // default XAMPP username
$password_db = "";        // default XAMPP password
$database = "guide";      // your database name

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["createpassword"];
    $confirm = $_POST["confirmpassword"];

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format!";
        exit;
    }

    // Password confirmation
    if ($password !== $confirm) {
        echo "Password doesn't match!";
        exit;
    }
    // Encrypt password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Save to text file
    $data = "$email|$hashed\n";
    file_put_contents("users.txt", $data, FILE_APPEND);

    // Connect to database
    $conn = new mysqli($servername, $username, $password_db, $database);
    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO signup (username, email, createpassword, confirmpassword) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sss",$username, $email, $hashed, $hashed);
    if ($stmt->execute()) {
        echo "Sign up successful! <a href='login.html'>Go to Login</a>";
    } else {
        echo "Database error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

