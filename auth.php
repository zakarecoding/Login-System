
<?php
session_start();

header("Content-Type: application/json; charset=UTF-8");

require_once "connection.php";

// JSON RESPONSE FUNCTION
function respond($status, $message, $extra = []) {
    echo json_encode(array_merge([
        "status" => $status,
        "message" => $message
    ], $extra));
    exit;
}

$action = $_POST["action"] ?? "";

try {

    // =========================
    // REGISTER
    // =========================

    if ($action === "register") {

        $username = trim($_POST["username"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($username === "" || $password === "") {
            respond("error", "All fields are required.");
        }

        if (strlen($username) < 3 || strlen($username) > 50) {
            respond("error", "Username must be between 3 and 50 characters.");
        }

        if (strlen($password) < 8) {
            respond("error", "Password must be at least 8 characters.");
        }

        // CHECK USERNAME
        $stmt = $conn->prepare(
            "SELECT id FROM users WHERE username = ? LIMIT 1"
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            respond("error", "Username already exists.");
        }

        // HASH PASSWORD
        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        // INSERT USER
        $stmt = $conn->prepare(
            "INSERT INTO users (username, password, role)
             VALUES (?, ?, 'user')"
        );

        $stmt->execute([$username, $hashedPassword]);

        respond("success", "Registration successful. Please login.");
    }

    // =========================
    // LOGIN
    // =========================

    elseif ($action === "login") {

        $username = trim($_POST["username"] ?? "");
        $password = $_POST["password"] ?? "";

        $remember = ($_POST["remember"] ?? "") === "1";

        if ($username === "" || $password === "") {
            respond("error", "Enter username and password.");
        }

        // FIND USER
        $stmt = $conn->prepare(
            "SELECT id, username, password, role
             FROM users
             WHERE username = ?
             LIMIT 1"
        );

        $stmt->execute([$username]);

        $user = $stmt->fetch();

        // VERIFY PASSWORD
        if (
            !$user ||
            !password_verify($password, $user["password"])
        ) {
            respond("error", "Incorrect username or password.");
        }

        // CREATE SESSION
        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];
        $_SESSION["last_activity"] = time();

        // REMEMBER USERNAME
        if ($remember) {

            setcookie("remember_username", $username, [
                "expires" => time() + (86400 * 30),
                "path" => "/",
                "httponly" => false,
                "samesite" => "Lax"
            ]);

        } else {

            setcookie("remember_username", "", [
                "expires" => time() - 3600,
                "path" => "/",
                "httponly" => false,
                "samesite" => "Lax"
            ]);
        }

        // REDIRECT BY ROLE
        $redirect = ($user["role"] === "admin")
            ? "admin.php"
            : "dashboard.php";

        respond(
            "success",
            "Login successful.",
            ["redirect" => $redirect]
        );
    }

    // =========================
    // LOGOUT
    // =========================

    elseif ($action === "logout") {

        $_SESSION = [];

        if (ini_get("session.use_cookies")) {

            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                "",
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        session_destroy();

        respond(
            "success",
            "Logout successful.",
            ["redirect" => "login.html"]
        );
    }

    // =========================
    // INVALID ACTION
    // =========================

    else {

        respond("error", "Invalid action.");

    }

} catch (Throwable $e) {

    error_log("AUTH ERROR: " . $e->getMessage());

    respond(
        "error",
        "Server error. Please check your database and PHP error log."
    );

}
