<?php
require_once "session_check.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
        body{font-family:Arial;background:#f1f5f9;margin:0;padding:40px}.panel{max-width:700px;margin:auto;background:white;padding:30px;border-radius:12px}
        button{padding:10px 18px;background:#dc2626;color:white;border:0;border-radius:6px;cursor:pointer}
        a{margin-right:15px}
    </style>
</head>
<body>
<div class="panel">
    <h1>Welcome, <?= htmlspecialchars($_SESSION["username"], ENT_QUOTES, "UTF-8") ?>!</h1>
    <p>This is the protected user dashboard. You must be logged in to view this page.</p>
    <a href="admin.php">Admin page</a>
    <button id="logoutBtn">Logout</button>
    <p id="message"></p>
</div>
<script>
document.getElementById("logoutBtn").addEventListener("click", async function() {
    const data = new FormData();
    data.append("action", "logout");
    const response = await fetch("auth.php", {method:"POST", body:data});
    const result = await response.json();
    window.location.href = result.redirect || "login.html";
});
</script>
</body>
</html>
<?php

require_once "session_check.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px #0002;
        }

        a {
            display: inline-block;
            padding: 12px 20px;
            margin: 8px 5px 0 0;
            background: #2563eb;
            color: white;
            border-radius: 6px;
            text-decoration: none;
        }

        .logout {
            background: #dc2626;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Welcome to Dashboard</h1>

    <h3>
        Hello, <?= htmlspecialchars($_SESSION["username"]) ?>
    </h3>

    <p>You have successfully logged in.</p>

    <p>
        Your Role:
        <?= htmlspecialchars($_SESSION["role"]) ?>
    </p>

    <?php if ($_SESSION["role"] === "admin"): ?>
        <a href="admin.php">Admin Panel</a>
    <?php endif; ?>

    <a href="logout.php" class="logout">Logout</a>

</div>

</body>
</html>