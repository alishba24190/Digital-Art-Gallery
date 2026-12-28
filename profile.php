
<?php
require_once "functions.php";
require_login();

$id = (int)($_GET["id"] ?? $_SESSION["user_id"]);

$stmt = $pdo->prepare(
    "SELECT id, username, created_at
     FROM users WHERE id=?"
);

$stmt->execute([$id]);
$user = $stmt->fetch();

if(!$user) {
    exit("Artist not found.");
}

$stmt = $pdo->prepare(
    "SELECT * FROM artworks
     WHERE user_id=?
     ORDER BY created_at DESC"
);

$stmt->execute([$id]);
$artworks = $stmt->fetchAll();

include "header.php";
?>

<section class="profile-section">

    <div class="profile-avatar">
        <?= e(strtoupper(substr($user["username"], 0, 1))) ?>
    </div>

    <h1><?= e($user["username"]) ?></h1>

    <p>Digital Art Creator</p>

    <p>
        Member since
        <?= e(date("F Y", strtotime($user["created_at"]))) ?>
    </p>

    <?php if($id == $_SESSION["user_id"]): ?>

        <a href="upload.php" class="main-btn">
            + Upload Artwork
        </a>

    <?php endif; ?>

</section>

<section class="gallery-section">

    <h2>My <span>Creative Portfolio</span></h2>

    <div class="art-grid">

        <?php foreach($artworks as $art): ?>

        <div class="art-card">

            <a href="artwork.php?id=<?= (int)$art["id"] ?>">
                <img src="<?= e($art["image"]) ?>"
                     alt="<?= e($art["title"]) ?>">
            </a>

            <div class="art-details">
                <h3><?= e($art["title"]) ?></h3>
                <p><?= e($art["category"]) ?></p>
            </div>

        </div>

        <?php endforeach; ?>

    </div>

    <?php if(!$artworks): ?>
        <p>No artwork uploaded yet.</p>
    <?php endif; ?>

</section>

<?php include "footer.php"; ?>
