
<?php
require_once "functions.php";

if(logged_in()) {
    header("Location: index.php");
    exit;
}

$error = "";

if(isset($_POST["register"])) {

    verify_csrf();

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if(strlen($username) < 3) {
        $error = "Username must have at least 3 characters.";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email.";
    }
    elseif(strlen($password) < 8) {
        $error = "Password must have at least 8 characters.";
    }
    else {

        $check = $pdo->prepare(
            "SELECT id FROM users WHERE email=? OR username=?"
        );
        $check->execute([$email, $username]);

        if($check->fetch()) {
            $error = "Username or email already exists.";
        }
        else {

            $hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $pdo->prepare(
                "INSERT INTO users(username,email,password)
                 VALUES(?,?,?)"
            );

            $stmt->execute([
                $username,
                $email,
                $hash
            ]);

            session_regenerate_id(true);

            $_SESSION["user_id"] = $pdo->lastInsertId();
            $_SESSION["username"] = $username;

            header("Location: index.php");
            exit;
        }
    }
}

include "header.php";
?>

<section class="auth-box">

    <h1>Create Account</h1>

    <p>Join our creative community.</p>

    <?php if($error): ?>
        <div class="error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">

        <?php csrf_field(); ?>

        <input
            type="text"
            name="username"
            placeholder="Username"
            required
            minlength="3"
        >

        <input
            type="email"
            name="email"
            placeholder="Email Address"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Create Password"
            required
            minlength="8"
        >

        <button name="register" class="main-btn">
            Create Account →
        </button>

    </form>

    <p>
        Already have an account?
        <a href="login.php">Login</a>
    </p>

</section>

<?php include "footer.php"; ?>
