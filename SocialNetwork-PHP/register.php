<style>
  body, html {
    height: 100%;
    margin: 0;
  }

  /* Wrapper koji drži pozadinsku sliku i centriranu formu */
  .bg-login {
    background-image: url('css/img/background.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    height: 100vh;

    display: flex;
    justify-content: center;
    align-items: center;
  }

  /* Forma sa belom pozadinom, blago providna, max širina i padding */
  .form-wrapper {
    background: rgba(255, 255, 255, 0.9); /* bela sa providnošću */
    padding: 30px;
    border-radius: 8px;
    max-width: 450px;
    width: 100%;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
  }

  /* Razmak između input polja */
  .form-group {
    margin-bottom: 15px;
  }
</style>

<?php
include('inc/header.php');
login_check_pages();
?>

<div class="bg-login">
    <div class="form-wrapper">
        <?php display_message(); ?>
        <?php validate_user_registration(); ?>

        <form method="POST">
            <div class="row">
                <div class="col-md-6">
                    <input type="text" name="first_name" placeholder="First Name" required class="form-control">
                </div>
                <div class="col-md-6">
                    <input type="text" name="last_name" placeholder="Last Name" required class="form-control">
                </div>
            </div><br>

            <div class="form-group">
                <input type="text" name="username" placeholder="Username" required class="form-control">
            </div>

            <div class="form-group">
                <input type="email" name="email" placeholder="Email Address" required class="form-control">
            </div>

            <div class="row">
                <div class="col-md-6">
                    <input type="password" name="password" placeholder="Password" required class="form-control">
                </div>
                <div class="col-md-6">
                    <input type="password" name="confirm_password" placeholder="Confirm Password" required class="form-control">
                </div>
            </div>

            <div class="text-center mt-3">
            <input type="submit" name="register-submit" value="Register Now" class="btn btn-primary" style="width: 200px;">
            </div>

        </form>
    </div>
</div>

<?php
include('inc/footer.php');
?>
