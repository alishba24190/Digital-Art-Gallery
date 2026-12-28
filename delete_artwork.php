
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
    "SELECT image FROM artworks
     WHERE id=? AND user_id=?"
);

$stmt->execute([$id, $_SESSION["user_id"]]);

$art = $stmt->fetch();

if($art) {

    $delete = $pdo->prepare(
        "DELETE FROM artworks WHERE id=? AND user_id=?"
    );

    $delete->execute([$id, $_SESSION["user_id"]]);

    if(strpos($art["image"], "uploads/") === 0) {

        $path = __DIR__ . "/" . $art["image"];

        if(is_file($path)) {
            unlink($path);
        }
    }

    $_SESSION["flash"] = "Artwork deleted successfully.";

}

header("Location: profile.php");
exit;
?>
