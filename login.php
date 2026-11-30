<!DOCTYPE html>
  <head>
    <?php
      $description = 'Login';
      include_once 'header.inc'
    ?>
    <style>
      
    </style>
  </head>
  <body>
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
        <br><br> 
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

</form>
    </div>
    <?php include_once 'footer.inc'?>
  </body>
