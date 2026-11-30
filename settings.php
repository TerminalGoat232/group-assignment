<?php 
  $host = '127.0.0.1';
  $db = 'susnium_management';
  $usr = 'root';
  $passw = ''; 

  $connection = new mysqli($host, $usr, $passw, $db);
  $connection->set_charset("utf8mb4");

if ($connection->connect_error) {
  die("Connection failed: " . $connection->connect_error);
}

