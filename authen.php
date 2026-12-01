<?php
  require_once 'settings.php';
  session_start();

  $usr_pwd_not_empty = isset($_POST['usr'], $_POST['pwd']);
  $logged_in = !empty($_SESSION['logged_in']);
  
  function login_fail($msg, $usr = '') {
    $_SESSION['login_err_msg'] = $msg;
    $_SESSION['login_username'] = $usr;

    header("Location: login.php");
    exit();
  }

  if ($_SERVER['REQUEST_METHOD'] == 'POST') {

      $q_pwd_hash = "SELECT password_hash FROM users WHERE username = ?";
      $login_usrname = trim($_POST["usr"] ?? '');
      $login_passw = $_POST["pwd"] ?? '';
      $_SESSION['login_username'] = $login_username;

      if ($login_usrname === '' && $login_passw === '') login_fail(
        "Username and password can not be empty!"
      );

      mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
      try {
        $stmt = $connection->prepare($q_pwd_hash);
        $stmt->bind_param("s", $login_usrname);
        $stmt->execute();

        $row = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if ($row && password_verify($login_passw, $row['password_hash'])) {

            session_regenerate_id(true);
            $_SESSION['logged_in'] = true;
            $_SESSION['login_username'] = $login_usrname;
            $_SESSION['last_activity'] = time();
             
            header("Location: manage.php");
            exit();

        } else login_fail('Invalid username or password!');
      } catch(mysqli_sql_exception $e){
          error_log($e->getMessage());
      }
  }

  if (!$logged_in) {
      header("Location: login.php");
      exit();
  }

?>

