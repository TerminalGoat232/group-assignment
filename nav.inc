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
      echo "<a href={$nE} {($set_cpage) ? $nE === $get_cpage: ''}>";
      echo "{$title}</a>";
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
  </nav>



