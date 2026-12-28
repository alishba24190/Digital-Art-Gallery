
<?php
require_once "functions.php";
require_login();

if($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

verify_csrf();

$id = (int)($_POST["artwork_id"] ?? 0);

$check = $pdo->prepare(
    "SELECT id FROM likes WHERE user_id=? AND artwork_id=?"
);

$check->execute([$_SESSION["user_id"], $id]);

if($check->fetch()) {

    $stmt = $pdo->prepare(
        "DELETE FROM likes
         WHERE user_id=? AND artwork_id=?"
    );

    $stmt->execute([$_SESSION["user_id"], $id]);

} else {

    $stmt = $pdo->prepare(
        "INSERT IGNORE INTO likes(user_id,artwork_id)
         VALUES(?,?)"
    );

    $stmt->execute([$_SESSION["user_id"], $id]);
}

header("Location: artwork.php?id=".$id);
exit;
?>
