
<?php
require_once "functions.php";

if(logged_in()) {
    header("Location: index.php");
    exit;
}

$error = "";

if(isset($_POST["login"])) {

    verify_csrf();

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE email=?"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if($user && password_verify(
        $password,
        $user["password"]
    )) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];

        header("Location: index.php");
        exit;

    } else {

        $error = "Invalid email or password.";

    }
}

include "header.php";
?>

<section class="auth-box">

    <h1>Welcome Back!</h1>

    <p>Login to explore your creative world.</p>

    <?php if($error): ?>
        <div class="error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">

        <?php csrf_field(); ?>

        <input
            type="email"
            name="email"
            placeholder="Email Address"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <button name="login" class="main-btn">
            Login →
        </button>

    </form>

    <p>
        Don't have an account?
        <a href="register.php">Register</a>
    </p>

</section>

<?php include "footer.php"; ?>
