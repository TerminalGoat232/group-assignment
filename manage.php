<?php
  require_once 'settings.php';
  session_start(); // Start the session

  // 1. Check if they are already logged in via a session
  if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
      
      // If not logged in, check if they submitted the form
      if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['usr'], $_POST['pwd'])) {
          
          $login_usrname = trim($_POST["usr"]);
          $login_passw = trim($_POST["pwd"]);

          $stmt = $connection->prepare("SELECT password_hash FROM users WHERE username = ?");
          $stmt->bind_param("s", $login_usrname);
          $stmt->execute();
          $result = $stmt->get_result();
          $row = $result->fetch_assoc();
          $stmt->close();

          // 2. Validate the password
          if ($row && password_verify($login_passw, $row['password_hash'])) {
              // SUCCESS: Set the session so they stay logged in
              $_SESSION['logged_in'] = true;
              $_SESSION['username'] = $login_usrname;
              
              // NO REDIRECT HERE. The code will just continue loading the page below.
          } else {
              // FAIL: Wrong username or password
              $error = "Invalid username or password.";
          }
      } else {
          // No form submitted and no session active
          $error = "Please log in to access this page.";
      }
  }
?>
<html>
  <head>
    <?php 
      $description = 'admin';   
      include_once 'header.inc'; 
    ?>
  </head>
<body>

Welcome <?php echo $_POST["usr"]; ?><br>
Your password is: <?php echo password_hash($login_passw, PASSWORD_DEFAULT); ?>

</body>
</html>
