<?php 
  $host = 'localhost';
  $db = 'susnium_management';
  $usr = 'db_admin';
  $passw = '';

  mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

  try {
    connection = new mysqli($host, $usr, $passw, $db);
    connection->set_charset("utf8mb4");

  } catch(mysqli_sql_exception $err) {
    error_log($err->getMessasge);
    exit("DB connection failed.");
  }
