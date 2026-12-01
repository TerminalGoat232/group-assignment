<?php
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
    }
  $set_current_page = 'aria-current="page"';
  $get_current_page = basename($_SERVER['PHP_SELF']);
  $navElements = [
    'index.php' => "Home",
    'about.php' => "About us",
    'apply.php' => "Join us",
    'jobs.php'  => "Jobs"
  ];
  $logged_in = !empty($_SESSION["logged_in"]);
  $logged_in_diff_page = $get_current_page !== "manage.php" && $logged_in;
  $logio_page = ($logged_in && $get_current_page === "manage.php") 
    ? 'logout.php' : 'login.php';
  $logio_title = $logged_in ? 'Log out' : 'Login';
  if ($logged_in_diff_page)
    $logio_title = "Manage";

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
      <a 
        href="<?=$logio_page?>"
        class="login-btt" 
        style="text-decoration: none;">
        <button 
          class="styled-submit" 
          style="
          <?php if ($logged_in_diff_page): ?>
            background-color:var(--ef-yellow-light);
          <?php elseif ($logged_in): ?>
            background-color:var(--ef-red-light);
          <?php else: ?>
            background-color:var(--ef-blue-light); 
          <?php endif;?>
            font-size: 1em;
            margin-top: 0.1em;
            padding: 0.5em 0.75em;
            color: var(--ef-bg1);" 
          aria-label="login"> 
            <?= $logio_title ?>
        </button>
      </a> 
    </div>
  </nav>



