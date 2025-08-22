
<style>
  body, html {
    height: 100%;
    margin: 0;
  }

  .bg-login {
    /* Pozadinska slika */
    background-image: url('css/img/img2.jpg');
    background-size: cover;       /* slika se rasteže da pokrije ceo ekran */
    background-position: center;  /* slika je centrirana */
    background-repeat: no-repeat; /* ne ponavlja se */
    height: 100vh;                /* visina 100% vidljivog dela ekrana */
    display: flex;
    justify-content: center;      /* centriraj horizontalno */
    align-items: center;          /* centriraj vertikalno */
  }
</style>

<?php
include('inc/header.php');
login_check_pages();
?>

<div class="bg-login">
    <div class="p-4 bg-white bg-opacity-75 rounded" style="max-width: 400px; width: 100%;">
        <?php display_message(); ?>
        <?php validate_user_login(); ?>

        <form method="POST">
            <div class="mb-3">
                <input type="email" name="email" placeholder="Email" required class="form-control">
            </div>
            <div class="mb-3">
                <input type="password" name="password" placeholder="Password" required class="form-control">
            </div>
            <input type="submit" name="login-submit" value="Log In" class="btn btn-primary w-100">
        </form>
    </div>
</div>

<?php
include('inc/footer.php');
?>
