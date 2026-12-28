
<?php
require_once "functions.php";
require_login();

if($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

verify_csrf();

$id = (int)($_POST["artwork_id"] ?? 0);

$stmt = $pdo->prepare(
    "SELECT id FROM artworks WHERE id=?"
);
$stmt->execute([$id]);

if($stmt->fetch()) {

    $check = $pdo->prepare(
        "SELECT id FROM saved_artworks
         WHERE user_id=? AND artwork_id=?"
    );

    $check->execute([$_SESSION["user_id"], $id]);

    if($check->fetch()) {

        $delete = $pdo->prepare(
            "DELETE FROM saved_artworks
             WHERE user_id=? AND artwork_id=?"
        );

        $delete->execute([$_SESSION["user_id"], $id]);

        $_SESSION["flash"] = "Artwork removed from saved collection.";

    } else {

        $insert = $pdo->prepare(
            "INSERT IGNORE INTO saved_artworks
             (user_id, artwork_id) VALUES (?,?)"
        );

        $insert->execute([$_SESSION["user_id"], $id]);

        $_SESSION["flash"] = "Artwork saved successfully.";

    }
}

$return = $_POST["return"] ?? "index.php";

$allowed = [
    "index.php",
    "explore.php",
    "saved.php",
    "artwork.php?id=".$id
];

header("Location: " .
    (in_array($return, $allowed, true) ? $return : "index.php"));

exit;
?>
