
<?php
require_once "functions.php";

$stmt = $pdo->query(
    "SELECT artworks.*, users.username
     FROM artworks
     JOIN users ON artworks.user_id=users.id
     ORDER BY artworks.created_at DESC
     LIMIT 20"
);

$artworks = $stmt->fetchAll();

include "header.php";
?>

<section class="hero">

    <div class="hero-content">

        <span class="tag">✦ CREATIVE COMMUNITY</span>

        <h1>
            Where Art Finds
            <span>Its Audience.</span>
        </h1>

        <p>
            Discover amazing digital artwork,
            collect your inspiration and share
            your creativity with the world.
        </p>

        <a href="explore.php" class="main-btn">
            Explore Gallery →
        </a>

        <a href="upload.php" class="secondary-btn">
            Share Your Art
        </a>

    </div>

    <div class="hero-image">
        <img
            src="https://images.unsplash.com/photo-1541961017774-22349e4a1262?w=800"
            alt="Abstract artwork"
        >
    </div>

</section>

<section class="gallery-section">

    <div class="section-title">
        <h2>Discover <span>Creative Art</span></h2>
        <a href="explore.php">View All →</a>
    </div>

    <div class="art-grid">

        <?php foreach($artworks as $art): ?>

        <div class="art-card">

            <a href="artwork.php?id=<?= (int)$art["id"] ?>">
                <img
                    src="<?= e($art["image"]) ?>"
                    alt="<?= e($art["title"]) ?>"
                >
            </a>

            <div class="art-details">

                <h3><?= e($art["title"]) ?></h3>

                <p>
                    By <?= e($art["username"]) ?>
                </p>

                <?php if(logged_in()): ?>

                <form action="save.php" method="POST">

                    <?php csrf_field(); ?>

                    <input type="hidden" name="artwork_id"
                           value="<?= (int)$art["id"] ?>">

                    <input type="hidden" name="return"
                           value="index.php">

                    <button class="save-btn">
                        ♡ Save
                    </button>

                </form>

                <?php else: ?>

                    <a href="login.php" class="save-btn">
                        ♡ Save
                    </a>

                <?php endif; ?>

            </div>

        </div>

        <?php endforeach; ?>

    </div>

</section>

<?php include "footer.php"; ?>
