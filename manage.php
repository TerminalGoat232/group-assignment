<?php 
require_once 'authen.php';
?>
<html>
  <head>
    <?php 
      $description = 'admin';   
      include_once 'header.inc'; 
    ?>
  </head>
<body>

Welcome <?php echo $_SESSION["username"]; ?>

</body>
</html>
