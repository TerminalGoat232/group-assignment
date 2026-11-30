<?php 
  $set_current_page = 'aria-current="page"';
  $get_current_page = basename($_SERVER['PHP_SELF']);
  $navElements = [
    'index.php' => "Home",
    'about.php' => "About us",
    'apply.php' => "Join us",
    'jobs.php'  => "Jobs"
  ];

  function renderNav($nv_elem, $get_cpage, $set_cpage){
    foreach ($nv_elem as $nE => $title) {
      // Set the current page highlight
      $cpage_attr = ($nE === $get_cpage) ? $set_cpage : '';

      echo "<a href='{$nE}' {$cpage_attr}>{$title}</a>\n";
    }
  }
?>

  <nav>
    <a class="logo-lnk" href="index.php">
      <img class="logo" src="images/logo_1.png" alt="Company Logo">
    </a>
    <?php 
      // Render the nav bar
      renderNav($navElements, $get_current_page, $set_current_page);
    ?>
    <div>
      <a href="login.php" class="login-btt" style="text-decoration: none;"><button 
        class="styled-submit" 
        style="
          background-color:var(--ef-blue-light); 
          font-size: 1em;
          margin-top: 0.1em;
          padding: 0.5em 0.75em;
          color: var(--ef-bg1);" 
        aria-label="login">
          Login
        </button></a> 
    </div>
  </nav>



