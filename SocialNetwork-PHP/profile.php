<?php
include('inc/header.php');
user_restrictions();
?>

<div class="container my-5">
    <?php display_message(); ?>

    <?php
    $user = get_user();
    
    echo "<div class='text-center mb-4'>";
    echo "<img class='profile-image rounded-circle img-thumbnail' src='" . htmlspecialchars($user['profile_image']) . "' alt='Profile Image' style='max-width: 150px; height: auto;'>";
    echo "</div>";

    user_profile_image_upload();
    ?>

    <form method="POST" enctype="multipart/form-data" class="mx-auto" style="max-width: 400px;">
        <div class="mb-3">
            <label for="profile_image_file" class="form-label">Select image to upload:</label>
            <input class="form-control" type="file" id="profile_image_file" name="profile_image_file" required>
        </div>
        <button type="submit" class="btn btn-primary w-100" name="submit">Upload Image</button>
    </form>
</div>

<?php
include('inc/footer.php');
?>
