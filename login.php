<?php
  session_start();
  $error_msg  = $_SESSION['login_err_msg'] ?? '';
  $usr_val = $_SESSION['login_username'] ?? '';
  unset($_SESSION['login_err_msg'], $_SESSION['login_username']);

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
      include_once 'includes/header.inc'
    ?>
    <style>
      
    </style>
  </head>
  <body>
    <a href="index.php"><- return</a>
    <div class="login-ctn">
      <form method="POST" action="manage.php">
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
            type="text" 
            placeholder="Your account password" 
            name="pwd" 
            
        />
        <br> 
        <button type="submit" class="login-confirm">
            Login
        </button> 
      </form>
      <br>
      <?= $_SESSION['logged_in'] ?>
      <div class="login-err-box">
        <p>
          <?= htmlspecialchars($error_msg); ?>
        </p> 
      </div>

</form>
    </div>
    <?php include_once 'includes/footer.inc'?>
  </body>
</html>
