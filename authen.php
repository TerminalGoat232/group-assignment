<?php
  require_once 'settings.php';
  session_start(); 
  $usr_pwd_not_empty = isset($_POST['usr'], $_POST['pwd']);
  $logged_in = !empty($_SESSION['logged_in']);
  
  function redirect_login($msg, $status) {
    $err_q = http_build_query(
      [
        'message' => $msg,
        'status'  => $status
      ]
    );

    header("Location: login.php?{$err_q}");
    exit();
  }
  
  if ($logged_in) {
      if ($usr_pwd_not_empty) {
          $query = "SELECT password_hash FROM users WHERE username = ?";
          $login_usrname = trim($_POST["usr"]);
          $login_passw = trim($_POST["pwd"]);

          $stmt = $connection->prepare($query);
          $stmt->bind_param("s", $login_usrname);
          $stmt->execute();

          $result = $stmt->get_result();
          $row = $result->fetch_assoc();
          $stmt->close();

          if ($row && password_verify($login_passw, $row['password_hash'])) {

              $_SESSION['logged_in'] = true;
              $_SESSION['username'] = $login_usrname;
              
              header("Location: manage.php");
              exit();

              
          } else {
            redirect_login(
              'Invalid username or password!',
              401
            );
          }
      } 
  } else { 
            redirect_login(
              'You need to login first!',
              401
            );
      }
?>

