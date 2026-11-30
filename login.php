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
            required
        /> 
        <br>
        <label for="pwd" class="form-label">
          Password
        </label>
        <input 
            type="text" 
            placeholder="Your account password" 
            name="pwd" 
            required
        />
        <br> 
        <button type="submit" class="login-confirm">
            Login
        </button> 
      </form>
      <br>
      <div class="login-err-box">
        <p> 
          <?php 
            echo htmlspecialchars($_GET['message'] ?? null);
          ?>
      </div>

</form>
    </div>
    <?php include_once 'includes/footer.inc'?>
  </body>
</html>
