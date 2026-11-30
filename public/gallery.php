<?php
// Image upload + gallery (merged from the original image_upload.php / upload.php / view.php).
require __DIR__ . '/../includes/bootstrap.php';
require_login();

const ALLOWED_IMAGE_TYPES = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/gif'  => 'gif',
    'image/webp' => 'webp',
];

if (is_post()) {
    csrf_check();
    $file = $_FILES['img_file'] ?? null;
    $max  = $config['upload_max_size'] ?? 2 * 1024 * 1024;

    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        flash('error', 'Please choose an image.');
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
        flash('error', 'Upload failed. Please try again.');
    } elseif ($file['size'] > $max) {
        flash('error', 'Image is too large (max ' . round($max / 1048576, 1) . ' MB).');
    } else {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(ALLOWED_IMAGE_TYPES[$mime]) || @getimagesize($file['tmp_name']) === false) {
            flash('error', 'Only JPG, PNG, GIF or WEBP images are allowed.');
        } else {
            // Never trust the client's file name: generate our own.
            $name = 'image-' . bin2hex(random_bytes(8)) . '.' . ALLOWED_IMAGE_TYPES[$mime];
            if (move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $name)) {
                db()->prepare('INSERT INTO uploaded_image (image_url) VALUES (?)')->execute([$name]);
                flash('success', 'Image uploaded.');
            } else {
                flash('error', 'Could not save the image. Is public/uploads writable?');
            }
        }
    }
    redirect('gallery.php');
}

$images = db()->query('SELECT * FROM uploaded_image ORDER BY id DESC')->fetchAll();

page_header('Gallery');
?>
<div class="card">
    <h1>Gallery</h1>
    <form method="post" enctype="multipart/form-data" class="inline">
        <?= csrf_field() ?>
        <input type="file" name="img_file" accept="image/jpeg,image/png,image/gif,image/webp" required>
        <button type="submit">Upload</button>
    </form>

    <?php if (!$images): ?>
        <p>No images yet.</p>
    <?php else: ?>
    <div class="gallery">
        <?php foreach ($images as $img): ?>
            <div class="picture"><img src="uploads/<?= e(rawurlencode($img['image_url'])) ?>" alt="Uploaded image <?= e($img['id']) ?>"></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<?php page_footer();
