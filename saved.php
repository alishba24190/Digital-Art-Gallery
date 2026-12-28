
<?php
require_once "functions.php";
require_login();

$stmt = $pdo->prepare(
    "SELECT artworks.*, users.username
     FROM saved_artworks
     JOIN artworks ON saved_artworks.artwork_id=artworks.id
     JOIN users ON artworks.user_id=users.id
     WHERE saved_artworks.user_id=?
     ORDER BY saved_artworks.created_at DESC"
);

$stmt->execute([$_SESSION["user_id"]]);

$artworks = $stmt->fetchAll();

include "header.php";
?>

<section class="explore-header">
    <h1>My <span>Saved Collection</span></h1>
    <p>Your favorite artwork, all in one place.</p>
</section>

<div class="art-grid">

    <?php foreach($artworks as $art): ?>

    <div class="art-card">

        <a href="artwork.php?id=<?= (int)$art["id"] ?>">
            <img src="<?= e($art["image"]) ?>"
                 alt="<?= e($art["title"]) ?>">
        </a>

        <div class="art-details">

            <h3><?= e($art["title"]) ?></h3>

            <p>By <?= e($art["username"]) ?></p>

            <form action="save.php" method="POST">

                <?php csrf_field(); ?>

                <input type="hidden" name="artwork_id"
                       value="<?= (int)$art["id"] ?>">

                <input type="hidden" name="return"
                       value="saved.php">

                <button class="save-btn">
                    ♥ Remove from Saved
                </button>

            </form>

        </div>

    </div>

    <?php endforeach; ?>

</div>

<?php if(!$artworks): ?>

<div class="empty-state">
    <h2>Your collection is empty!</h2>
    <p>Explore artwork and save your favorites.</p>
    <a href="explore.php" class="main-btn">Explore Art</a>
</div>

<?php endif; ?>

<?php include "footer.php"; ?>
