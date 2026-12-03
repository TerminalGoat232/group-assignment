<?php
  session_start();
  $_SESSION = [];
  // if use cookies then ends in 3667 seconds (about an hour)
  if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(
      session_name(), 
      '', 
      time() - 3667, 
      $p['path'], 
      $p['domain'], 
      $p['secure'], 
      $p['httponly']
    );
  }
  session_destroy();
  header("Location: index.php");
  exit();
?>
