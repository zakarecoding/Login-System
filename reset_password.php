
<?php
require_once "connection.php";

if (!in_array($_SERVER["REMOTE_ADDR"], ["127.0.0.1", "::1"])) {
    exit("Local access only.");
}

$username = "zakaria";
$newPassword = "Zakaria@123";

$hash = password_hash($newPassword, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "UPDATE users SET password = ? WHERE username = ?"
);

$stmt->execute([$hash, $username]);

if ($stmt->rowCount() > 0) {
    echo "Password updated successfully!";
} else {
    $check = $conn->prepare(
        "SELECT id FROM users WHERE username = ?"
    );
    $check->execute([$username]);

    echo $check->fetch()
        ? "Password is already set to this value or unchanged."
        : "Username not found.";
}
?>
