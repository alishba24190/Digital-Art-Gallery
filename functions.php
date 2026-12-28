
<?php
require_once "config.php";

function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        "UTF-8"
    );
}

function logged_in() {
    return isset($_SESSION["user_id"]);
}

function require_login() {
    if (!logged_in()) {
        header("Location: login.php");
        exit;
    }
}

function csrf_field() {
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }

    echo '<input type="hidden" name="csrf" value="' .
        e($_SESSION["csrf"]) . '">';
}

function verify_csrf() {
    $token = $_POST["csrf"] ?? "";

    if (
        $_SERVER["REQUEST_METHOD"] === "POST" &&
        !hash_equals($_SESSION["csrf"] ?? "", $token)
    ) {
        die("Invalid request. Please try again.");
    }
}

function flash_message() {
    if (isset($_SESSION["flash"])) {
        echo '<div class="flash">' .
            e($_SESSION["flash"]) .
            '</div>';

        unset($_SESSION["flash"]);
    }
}
?>
