<?php
include('inc/header.php');
?>

<?php if (isset($_SESSION['email'])): ?>
    <?php create_post(); ?>

    <div class="container mt-5">
        <h3 class="mb-3">Create new post</h3>
        <form method="POST">
            <div class="mb-3">
                <textarea class="form-control" name="post_content" rows="5" placeholder="What's on your mind?"></textarea>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Post</button>
        </form>

        <div class="mt-3">
            <?php display_message(); ?>
        </div>

        <hr class="my-4">

        <div class="posts">
            <?php fetch_all_posts(); ?>
        </div>
    </div>

   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>

<?php else: ?>

    <!-- Full-screen slika -->
    <div class="full-image">
    <img src="css/img/img.jpg" alt="Welcome image" class="welcome-image">
    </div>


    <!-- Tekst preko slike -->
    <div class="position-absolute top-50 start-50 translate-middle text-center text-white">
        <h1 class="display-4 fw-bold">Welcome</h1>
        <p class="lead">Click <a href="login.php" class="btn btn-light">here</a> to login!</p><br><br>
    </div>

    
    <style>
      .full-image {
        width: 100vw;
        height: 100vh;
        overflow: hidden;
        position: relative;
    }

    .welcome-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .full-image::after {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.4);
    }

    </style>

<?php endif; ?>

<?php
include('inc/footer.php');
?>