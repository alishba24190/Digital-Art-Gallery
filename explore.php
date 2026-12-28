
<?php
require_once "functions.php";

$search = trim($_GET["search"] ?? "");
$category = trim($_GET["category"] ?? "");

$sql = "SELECT artworks.*, users.username
        FROM artworks
        JOIN users ON artworks.user_id=users.id
        WHERE 1=1";

$params = [];

if($search !== "") {
    $sql .= " AND (artworks.title LIKE ?
              OR artworks.description LIKE ?
              OR users.username LIKE ?)";

    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if($category !== "") {
    $sql .= " AND artworks.category = ?";
    $params[] = $category;
}

$sql .= " ORDER BY artworks.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$artworks = $stmt->fetchAll();

$categories = [
    "Illustration",
    "Digital Painting",
    "Photography",
    "3D Art",
    "Typography",
    "Abstract",
    "Other"
];

include "header.php";
?>

<section class="explore-header">

    <h1>Explore <span>Artworks</span></h1>

    <p>Discover creative ideas from talented artists.</p>

</section>

<form class="search-form" method="GET">

    <input
        type="search"
        name="search"
        placeholder="Search artwork or artist..."
        value="<?= e($search) ?>"
    >

    <select name="category">

        <option value="">All Categories</option>

        <?php foreach($categories as $cat): ?>

        <option value="<?= e($cat) ?>"
            <?= $category === $cat ? "selected" : "" ?>>
            <?= e($cat) ?>
        </option>

        <?php endforeach; ?>

    </select>

    <button class="main-btn">Search</button>

</form>

<div class="art-grid">

    <?php foreach($artworks as $art): ?>

    <div class="art-card">

        <a href="artwork.php?id=<?= (int)$art["id"] ?>">
            <img src="<?= e($art["image"]) ?>"
                 alt="<?= e($art["title"]) ?>">
        </a>

        <div class="art-details">

            <h3><?= e($art["title"]) ?></h3>

            <p>
                <?= e($art["category"]) ?>
                · By <?= e($art["username"]) ?>
            </p>

            <a href="artwork.php?id=<?= (int)$art["id"] ?>"
               class="save-btn">
                View Artwork →
            </a>

        </div>

    </div>

    <?php endforeach; ?>

</div>

<?php if(!$artworks): ?>
    <div class="empty-state">
        <h2>No artwork found!</h2>
        <p>Try another search or category.</p>
        <a href="explore.php" class="main-btn">Show All Artwork</a>
    </div>
<?php endif; ?>

<?php include "footer.php"; ?>
