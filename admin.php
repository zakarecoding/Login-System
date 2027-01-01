<?php
require_once "session_check.php";

if (($_SESSION["role"] ?? "") !== "admin") {
    http_response_code(403);
    ?>
    <!DOCTYPE html>
    <html lang="en"><head><meta charset="UTF-8"><title>Access Denied</title></head>
    <body style="font-family:Arial;text-align:center;padding:50px">
        <h1>403 - Access Denied</h1>
        <p>Only administrators can open this page.</p>
        <a href="dashboard.php">Return to dashboard</a>
    </body></html>
    <?php
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body{font-family:Arial;background:#f1f5f9;margin:0;padding:40px}.panel{max-width:700px;margin:auto;background:white;padding:30px;border-radius:12px}
        button{padding:10px 18px;background:#dc2626;color:white;border:0;border-radius:6px;cursor:pointer}
    </style>
</head>
<body>
<div class="panel">
    <h1>Admin Dashboard</h1>
    <p>Welcome, <?= htmlspecialchars($_SESSION["username"], ENT_QUOTES, "UTF-8") ?>.</p>
    <p><strong>Admin access granted.</strong> Only users with the admin role can see this page.</p>
    <a href="dashboard.php">User dashboard</a>
    <button id="logoutBtn">Logout</button>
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

if ($_SESSION["role"] !== "admin") {

    http_response_code(403);

    exit("Access Denied! Only administrators can access this page.");

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            text-align: center;
            padding: 50px;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            max-width: 600px;
            margin: auto;
        }

        a {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 6px;
            margin: 5px;
        }
    </style>

</head>

<body>

<div class="container">

    <h1>Admin Dashboard</h1>

    <h3>Welcome Administrator!</h3>

    <p>Only administrators can access this page.</p>

    <a href="dashboard.php">Back to Dashboard</a>

    <a href="logout.php">Logout</a>

</div>

</body>
</html>