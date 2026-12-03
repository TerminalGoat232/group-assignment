<?php
  session_start();
  $error_msg  = $_SESSION['login_err_msg'] ?? '';
  $usr_val = $_SESSION['login_username'] ?? '';
  unset($_SESSION['login_err_msg']);

  // To admin page instantly if already logged in
  if (!empty($_SESSION['logged_in'])) {
    header("Location: manage.php");
    exit();
  }
  
?>
<!DOCTYPE html>
<html>
  <head>
    <?php
      $description = 'Login';
      include_once 'includes/header.inc';
      include_once 'settings.php'; 

      echo disable_anim_on_($_SESSION['login_fail_count'] > 0);

    ?>

  </head>
  <body>
    <main>
    <div class="login-ctn">
      <a href="index.php" class="return-btn">↩</a>
      <form method="POST" action="manage.php">
        <div class="login-brand">
          <img class="logo" src="images/logo_1.png" alt="Company Logo">
          <span class="logo-addi">usnium</span>
          <p> renewables </p>
        </div>
        <label for="usr" class="form-label">
          Name
        </label>
        <input 
            type="text" 
            placeholder="Your account username" 
            name="usr"
        />
        <br>
        <label for="pwd" class="form-label">
          Password
        </label>
        <input 
            type="password" 
            placeholder="Your account password" 
            name="pwd" 
            
        />
        <br>
          <button type="submit" class="login-confirm">
              Login
          </button> 
      </form>
      <br>

    <?php if ($error_msg !== ''): ?>
        <div class="login-err-box">
            <p><?= htmlspecialchars($error_msg) ?></p>
        </div>
    <?php endif; ?>
    </div>
    </main>
    <?php include_once 'includes/footer.inc'?>
  </body>
</html>
