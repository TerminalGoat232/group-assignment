<?php 
  // get the current page name without the .php extension
  $get_current_page = pathinfo($_SERVER['SCRIPT_NAME'] ?? '', PATHINFO_FILENAME);
  $titles= [
    'index' => "Home",
    'about' => "About us",
    'apply' => "Apply For a Job",
    'jobs'  => "Jobs Opening",
    'manage' => "Management",
    'login' => "Login",
    'process_eoi' => "Application Received"
  ];
  // only allow known pages to be used in the generated header
  if (!array_key_exists($get_current_page, $titles)) 
    $get_current_page = 'index';
  

  function renderHeader($tits, $desc){
      global $get_current_page;
      $pg_title = ($tits[$get_current_page] ?? 'Home') . ' | Susnium Clean Energy (Group G03)'; 
      $desc = isset($desc) ? $desc : 'Page'; 
      $pg_title = htmlspecialchars($pg_title, ENT_QUOTES, 'UTF-8');
      $desc = htmlspecialchars($desc, ENT_QUOTES, 'UTF-8');
      echo '<meta name="description"' . ' content="'.$pg_title . ' - ' . $desc . '">'."\n";
      echo "<title>{$pg_title}</title>";
      echo '<link href="css/' . htmlspecialchars($get_current_page, ENT_QUOTES, 'UTF-8') . '.css" rel="stylesheet">'."\n";
  }
?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/svg+xml" href="images/favicon.svg">
  <link href="css/styles.css" rel="stylesheet">
  <?php 
    // Render the header    
    renderHeader($titles, $description);
  ?>


