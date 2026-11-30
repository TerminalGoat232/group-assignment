<?php 
require_once 'authen.php';
?>
<html>
  <head>
    <?php 
      $description = 'admin';   
      include_once 'includes/header.inc'; 
    ?>
  </head>

<body>

Welcome <?php echo $_SESSION["username"]; ?>

<?php include_once 'includes/footer.inc';?>
</body>
</html>
