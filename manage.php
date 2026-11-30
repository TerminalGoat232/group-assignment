<?php 
require_once 'authen.php';
?>
<html>
  <head>
    <?php 
      $description = 'Admin management';   
      include_once 'includes/header.inc'; 
    ?>
  </head>

<body>

  Welcome <?php echo $_SESSION["login_username"]; ?>
  <a href="logout.php">Log out</a>
  <?php include_once 'includes/footer.inc';?>
</body>
</html>
