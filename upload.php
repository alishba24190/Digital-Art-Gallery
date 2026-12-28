
<?php
require_once "functions.php";
require_login();

$error = "";

$categories = [
    "Illustration",
    "Digital Painting",
    "Photography",
    "3D Art",
    "Typography",
    "Abstract",
    "Other"
];

if(isset($_POST["upload"])) {

    verify_csrf();

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $category = $_POST["category"];

    if($title === "" || strlen($title) > 120) {
        $error = "Enter a valid artwork title.";
    }
    elseif(!in_array($category, $categories, true)) {
        $error = "Select a valid category.";
    }
    elseif(!isset($_FILES["image"]) ||
           $_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
        $error = "Please select an image.";
    }
    else {

        $file = $_FILES["image"];

        $mime = mime_content_type($file["tmp_name"]);

        $allowed = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp",
            "image/gif" => "gif"
        ];

        if($file["size"] > 5 * 1024 * 1024) {

            $error = "Image must be smaller than 5 MB.";

        }
        elseif(!isset($allowed[$mime])) {

            $error = "Only JPG, PNG, WEBP and GIF are allowed.";

        }
        else {

            if(!is_dir("uploads")) {
                mkdir("uploads", 0755, true);
            }

            $filename = bin2hex(random_bytes(16)) .
                        "." . $allowed[$mime];

            $path = "uploads/" . $filename;

            if(move_uploaded_file($file["tmp_name"], $path)) {

                $stmt = $pdo->prepare(
                    "INSERT INTO artworks
                    (user_id,title,description,category,image)
                    VALUES(?,?,?,?,?)"
                );

                $stmt->execute([
                    $_SESSION["user_id"],
                    $title,
                    $description,
                    $category,
                    $path
                ]);

                $_SESSION["flash"] =
                    "Artwork uploaded successfully!";

                header("Location: index.php");
                exit;

            } else {
                $error = "Unable to upload image.";
            }
        }
    }
}

include "header.php";
?>

<section class="auth-box upload-box">

    <h1>Share Your <span>Artwork</span></h1>

    <p>Upload your creativity to Artify.</p>

    <?php if($error): ?>
        <div class="error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <?php csrf_field(); ?>

        <input
            type="text"
            name="title"
            placeholder="Artwork Title"
            maxlength="120"
            required
        >

        <textarea
            name="description"
            placeholder="Describe your artwork..."
            rows="5"
        ></textarea>

        <select name="category" required>

            <?php foreach($categories as $cat): ?>
                <option value="<?= e($cat) ?>">
                    <?= e($cat) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label class="file-label">
            Choose Artwork Image
            <input
                type="file"
                name="image"
                id="artFile"
                accept="image/jpeg,image/png,image/webp,image/gif"
                required
            >
        </label>

        <img id="imagePreview" alt="Image preview">

        <button name="upload" class="main-btn">
            Publish Artwork →
        </button>

    </form>

</section>

<?php include "footer.php"; ?>
