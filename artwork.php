
<?php
require_once "functions.php";

$id = (int)($_GET["id"] ?? 0);

$stmt = $pdo->prepare(
    "SELECT artworks.*, users.username, users.id AS artist_id
     FROM artworks
     JOIN users ON artworks.user_id=users.id
     WHERE artworks.id=?"
);

$stmt->execute([$id]);
$art = $stmt->fetch();

if(!$art) {
    http_response_code(404);
    exit("Artwork not found.");
}

$count = $pdo->prepare(
    "SELECT COUNT(*) FROM likes WHERE artwork_id=?"
);
$count->execute([$id]);
$likes = $count->fetchColumn();

$liked = false;
$saved = false;

if(logged_in()) {

    $q = $pdo->prepare(
        "SELECT id FROM likes WHERE user_id=? AND artwork_id=?"
    );
    $q->execute([$_SESSION["user_id"], $id]);
    $liked = (bool)$q->fetch();

    $q = $pdo->prepare(
        "SELECT id FROM saved_artworks
         WHERE user_id=? AND artwork_id=?"
    );
    $q->execute([$_SESSION["user_id"], $id]);
    $saved = (bool)$q->fetch();
}

include "header.php";
?>

<section class="artwork-detail">

    <div class="detail-image">
        <img src="<?= e($art["image"]) ?>"
             alt="<?= e($art["title"]) ?>">
    </div>

    <div class="detail-info">

        <span class="tag"><?= e($art["category"]) ?></span>

        <h1><?= e($art["title"]) ?></h1>

        <h3>
            Artist:
            <a href="profile.php?id=<?= (int)$art["artist_id"] ?>">
                <?= e($art["username"]) ?>
            </a>
        </h3>

        <p><?= nl2br(e($art["description"])) ?></p>

        <p class="like-number">
            ♥ <?= (int)$likes ?> Likes
        </p>

        <?php if(logged_in()): ?>

            <form action="like.php" method="POST">
                <?php csrf_field(); ?>

                <input type="hidden" name="artwork_id"
                       value="<?= $id ?>">

                <button class="main-btn">
                    <?= $liked ? "♥ Liked" : "♡ Like Artwork" ?>
                </button>
            </form>

            <form action="save.php" method="POST">
                <?php csrf_field(); ?>

                <input type="hidden" name="artwork_id"
                       value="<?= $id ?>">

                <input type="hidden" name="return"
                       value="artwork.php?id=<?= $id ?>">

                <button class="secondary-btn">
                    <?= $saved ? "♥ Saved" : "＋ Save Artwork" ?>
                </button>
            </form>

        <?php else: ?>

            <a href="login.php" class="main-btn">
                Login to Like and Save
            </a>

        <?php endif; ?>

        <?php if(logged_in() &&
            (int)$_SESSION["user_id"] === (int)$art["user_id"]): ?>

            <form action="delete_artwork.php" method="POST"
                  onsubmit="return confirm('Delete this artwork?')">

                <?php csrf_field(); ?>

                <input type="hidden" name="artwork_id"
                       value="<?= $id ?>">

                <button class="delete-btn">
                    Delete My Artwork
                </button>

            </form>

        <?php endif; ?>

    </div>

</section>

<?php include "footer.php"; ?>
