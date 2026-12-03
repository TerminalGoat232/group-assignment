<?php
  require_once 'settings.php';
  session_start();
  $usr_pwd_not_empty = isset($_POST['usr'], $_POST['pwd']);
  $logged_in = !empty($_SESSION['logged_in']);
  $login_lim = 5; 
  function login_fail($msg, $usr = '') {
    $_SESSION['login_err_msg'] = $msg;
    $_SESSION['login_username'] = $usr;
    $_SESSION['login_fail_count'] = ($_SESSION['login_fail_count'] ?? 0) + 1;

    header("Location: login.php");
    exit();
  }

  if ($_SESSION['login_fail_count'] >= $login_lim) {
    $_SESSION["brute_force_penalty"]++;
    $_SESSION['penalty_time'] = time() + 30 * $_SESSION['brute_force_penalty'] ;
    $_SESSION['login_fail_count'] = 0;
  }
  $_SESSION["login_dT"] = ($_SESSION['penalty_time'] ?? time()) - time();

  if ($_SERVER['REQUEST_METHOD'] == 'POST' && $usr_pwd_not_empty) {
      if ($_SESSION["login_dT"] > 0) {
        $_SESSION['login_fail_count'] += 1;
        $_SESSION['login_err_msg'] = "Sorry, try again in {$_SESSION["login_dT"]}s.";
        header("Location: login.php");
        exit();
      } else {
        unset($_SESSION['brute_force_penalty']);
        $_SESSION['penalty_time'] = time();
      }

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
            unset(
              $_SESSION['brute_force_penalty'],
              $_SESSION['penalty_time'], 
              $_SESSION['login_fail_count']
            );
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

