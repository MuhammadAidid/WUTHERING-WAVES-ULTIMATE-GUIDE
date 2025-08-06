<?php
session_start();

/* ---------- Database Connection (Admin DB) ---------- */
$dsn_admin = 'mysql:host=localhost;dbname=admin_system;charset=utf8mb4';
$username_admin = 'root';
$password_admin = '';

try {
    $pdo_admin = new PDO($dsn_admin, $username_admin, $password_admin);
    $pdo_admin->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Admin DB Connection failed: " . $e->getMessage());
}

/* ---------- Logout ---------- */
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

/* ---------- Login Process ---------- */
if (!isset($_SESSION['admin'])) {
    if (isset($_POST['email']) && isset($_POST['password'])) {
        $stmt = $pdo_admin->prepare("SELECT * FROM admins WHERE email = ? AND password = ?");
        $stmt->execute([$_POST['email'], $_POST['password']]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin) {
            $_SESSION['admin'] = true;
            $_SESSION['admin_email'] = $admin['email'];
            header("Location: ".$_SERVER['PHP_SELF']);
            exit;
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Admin Login</title>
        <script>
        document.addEventListener("DOMContentLoaded", function(){
            const email = prompt("Enter Admin Email:");
            const pass = email ? prompt("Enter Admin Password:") : null;
            if(email && pass){
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '';
                
                const eInput = document.createElement('input');
                eInput.type = 'hidden';
                eInput.name = 'email';
                eInput.value = email;
                form.appendChild(eInput);
                
                const pInput = document.createElement('input');
                pInput.type = 'hidden';
                pInput.name = 'password';
                pInput.value = pass;
                form.appendChild(pInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        });
        </script>
    </head>
    <body></body>
    </html>
    <?php
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; }
    main.admin-panel { background: #fff; max-width: 900px; margin: 30px auto; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);}
    nav button { margin-right: 10px; padding: 8px 15px; cursor: pointer; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px;}
    table th, table td { border: 1px solid #ddd; padding: 8px;}
    table th { background: #f0f0f0; }
  </style>
</head>
<body>
<main class="admin-panel">
  <h1>Admin Dashboard</h1>
  <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_email']); ?></p>

  <nav style="margin-bottom: 1rem;">
    <button onclick="switchTab('logs')">Contact Logs</button>
    <button onclick="switchTab('tools')">Tools</button>
    <button onclick="switchTab('users')">User Management</button>
    <button onclick="window.location='?logout=1'">Logout</button>
  </nav>

  <!-- Contact Logs -->
  <section id="logs" class="tab-content">
    <h2>Contact Messages</h2>
    <pre style="background:#f0f0f0; padding:1rem; max-height:300px; overflow:auto;"><?php 
      echo file_exists('messages.txt') ? htmlspecialchars(file_get_contents('messages.txt')) : 'No messages yet.';
    ?></pre>
  </section>

  <!-- Tools -->
  <section id="tools" class="tab-content" style="display:none;">
    <h2>Character JSON Data</h2>
    <pre style="background:#f0f0f0; padding:1rem; max-height:300px; overflow:auto;"><?php 
      echo file_exists('data/characters.json') ? htmlspecialchars(file_get_contents('data/characters.json')) : 'No character data.';
    ?></pre>
  </section>

  <!-- User Management -->
  <section id="users" class="tab-content" style="display:none;">
    <h2>User Management</h2>
    <?php
        // Sambungan DB untuk user
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "guide";

        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $sql = "SELECT email, password, username FROM users";
        $result = $conn->query($sql);
    ?>
    <table>
        <tr>
            <th>#</th>
            <th>Email</th>
            <th>Password</th>
            <th>Username</th>
        </tr>
        <?php
        $serialNumber = 1;
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>".$serialNumber++."</td>";
                echo "<td>".$row['email']."</td>";
                echo "<td>".$row['password']."</td>";
                echo "<td>".$row['username']."</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No users found</td></tr>";
        }
        $conn->close();
        ?>
    </table>
  </section>
</main>

<script>
function switchTab(tabId) {
  document.querySelectorAll('.tab-content').forEach(t => t.style.display = 'none');
  document.getElementById(tabId).style.display = 'block';
}
</script>
</body>
</html>
