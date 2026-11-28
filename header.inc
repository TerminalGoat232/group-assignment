<?php 
  // get the current page name and remove the .php
  $get_current_page = substr(basename($_SERVER['PHP_SELF']), 0, -4);
  $titles= [
    'index' => "Home",
    'about' => "About us",
    'apply' => "Apply For a Job",
    'jobs'  => "Jobs Opening"
  ];
//| Susnium Clean Energy (Group G03)
  function renderHeader($tits, $desc){
      global $get_current_page;
      $pg_title = $tits[$get_current_page] . ' | Susnium Clean Energy (Group G03)';
      // Gore 
      $desc = isset($desc) ? $desc : 'Page'; 
      echo '<meta name="description"' . ' content="'.$pg_title . ' - ' . $desc . '">'."\n";
      echo "<title>{$pg_title}</title>";
      echo '<link href="css/' . $get_current_page . '.css" rel="stylesheet">'."\n";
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


