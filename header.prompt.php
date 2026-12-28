
<?php
require_once "functions.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artify - Digital Art Gallery</title>

    <link rel="stylesheet" href="assets/style.css">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="navbar">

    <a href="index.php" class="logo">
        ✦ ARTIFY<span>.</span>
    </a>

    <nav>
        <a href="index.php">Home</a>
        <a href="explore.php">Explore</a>
        <a href="about.php">About</a>

        <?php if(logged_in()): ?>
            <a href="saved.php">Saved</a>
            <a href="profile.php">Profile</a>
            <a href="upload.php">Upload +</a>
        <?php endif; ?>
    </nav>

    <div class="nav-buttons">

        <?php if(logged_in()): ?>

            <a href="logout.php" class="login-btn">
                Logout
            </a>

        <?php else: ?>

            <a href="login.php" class="login-btn">
                Login
            </a>

            <a href="register.php" class="join-btn">
                Join Artify
            </a>

        <?php endif; ?>

    </div>

</header>

<main class="container">

<?php flash_message(); ?>
