<?php
require_once "settings.php";

$conn = @mysqli_connect($host, $user, $pwd, $sql_db);
if (!$conn) {
    die("<p>Database connection failure: " . mysqli_connect_error() . "</p>");
}
mysqli_set_charset($conn, "utf8mb4");

// Xử lý từ khóa tìm kiếm (nếu có)
$search = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($search !== '') {
    $sql = "SELECT * FROM jobs 
            WHERE job_ref LIKE ? 
               OR job_name LIKE ? 
               OR job_description LIKE ? 
               OR responsibilities LIKE ? 
               OR requirements LIKE ?";
    $stmt = mysqli_prepare($conn, $sql);
    $like = "%" . $search . "%";
    mysqli_stmt_bind_param($stmt, "sssss", $like, $like, $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT * FROM jobs";
    $result = mysqli_query($conn, $sql);
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <?php
      $description = "COS10026 Web Technology Project - Find your suitable career now!";
      include_once "includes/header.inc";
    ?>
  </head>
  <body id="top">
    <header>    
      <?php include_once 'includes/nav.inc'; ?>
    </header>

    <main>
      <!-- H1 -->
      <div class="bg-overlay">
        <section style="width: 100%; padding: clamp(3rem, 10vw, 8rem) 2rem;">
          <h1>Current Opening Jobs</h1>
        </section>
      </div>

      <!-- Search bar -->
      <form 
        class="revealTriggerSlideInY" 
        method="GET" 
        action="jobs.php" 
        style="transform: translateY(200em);"
      >  
        <div class="form-inner-ctn">
          <label for="main-search" class="form-label">
            Search jobs
          </label>
          <input 
            type="search" 
            name="q"
            placeholder="Search jobs..." 
            id="main-search"
            value="<?php echo htmlspecialchars($search); ?>"
          />  
          <button type="submit" class="styled-submit" aria-label="search">
            <i class="tile nf nf-seti-search" aria-hidden="true"></i>
          </button>
        </div>
      </form>

      <?php if ($search !== ''): ?>
        <p style="text-align: center; margin-top: 1rem;">
          Showing results for: <strong><?php echo htmlspecialchars($search); ?></strong> 
          (<a href="jobs.php">Clear search</a>)
        </p>
      <?php endif; ?>

      <!-- Jobs -->
      <section class="job-info-ctn revealTriggerSlideInY" style="transform: translateY(100em);"> 
        <style>
          .job-info:has(details[open]) { 
            border-color: var(--ef-green);
            margin-bottom: 1em;
          }
        </style>

        <?php if ($result && mysqli_num_rows($result) > 0): ?>
          <?php $index = 1; ?>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <?php
              $min_sal = number_format((float)$row['min_salary']);
              $max_sal = number_format((float)$row['max_salary']);
              $salary_text = ($row['min_salary'] == $row['max_salary']) 
                ? "$$min_sal / year" 
                : "$$min_sal - $$max_sal / year";
            ?>
            <section aria-labelledby="info<?php echo $index; ?>" class="job-info">
              <h2 id="info<?php echo $index; ?>">
                <?php echo htmlspecialchars($row['job_name']); ?>
              </h2>
              <p class="job-desc">
                <?php echo htmlspecialchars($row['job_description']); ?>
              </p>
              <details>
                <summary>View details</summary>
                <aside>
                  The job is included with health insurance, paid time off, retirement plan and multiple opportunities for growing and developing career.
                </aside>
                <h3>Salary:</h3>
                <ul>
                  <li><?php echo htmlspecialchars($salary_text); ?></li>
                </ul>
                <h3>Reporting line:</h3>
                <ul>
                  <li><?php echo htmlspecialchars($row['reporting_line']); ?></li>
                </ul>
                <h3>Responsibilities:</h3>
                <ul>
                  <?php 
                    $resp_list = explode("\n", trim($row['responsibilities']));
                    foreach ($resp_list as $item): 
                      if (trim($item) !== ''):
                  ?>
                    <li><?php echo htmlspecialchars(trim($item)); ?></li>
                  <?php 
                      endif;
                    endforeach; 
                  ?>
                </ul>
                <h3>Requirements:</h3>
                <ol type="1">
                  <?php 
                    $req_list = explode("\n", trim($row['requirements']));
                    foreach ($req_list as $item): 
                      if (trim($item) !== ''):
                  ?>
                    <li><?php echo htmlspecialchars(trim($item)); ?></li>
                  <?php 
                      endif;
                    endforeach; 
                  ?>
                </ol>
                <br>
                <a href="apply.php?job_ref=<?php echo urlencode($row['job_ref']); ?>" class="apply-link">
                  APPLY FOR THIS POSITION
                </a>
              </details>
            </section>
            <?php $index++; ?>
          <?php endwhile; ?>
        <?php else: ?>
          <section class="job-info">
            <h2>No jobs found</h2>
            <p class="job-desc">No matching positions were found in the database.</p>
          </section>
        <?php endif; ?>

      </section>
    </main>
    
    <!-- To top button -->
    <a href="#top" class="to-top-button styled-submit">↑</a>

    <!-- The page's footer-->
    <?php include 'includes/footer.inc'; ?> 
  </body>
</html>
<?php
mysqli_close($conn);
?>
