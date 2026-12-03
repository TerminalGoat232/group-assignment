<?php 
require_once 'settings.php';
require_once 'authen.php';

$allowed_search_types = ['jobref', 'firstname', 'lastname', 'wholename'];
$search_type = $_GET['search_type'] ?? 'jobref';
if (!in_array($search_type, $allowed_search_types, true)) {
  $search_type = 'jobref';
}

// The apply button only applies the selected search type, and it does not search
$is_apply_selection = isset($_GET['update_type']);
$status_to_update = [
  'eoi_id' => $_GET['status_matching_eoi_id'] ?? null,
  'status' => $_GET['status'] ?? null
];
$allowed_sort_fields = [
  'EOI_id', 'job_ref', 'first_name', 'last_name', 'DoB', 'sex',
  'street_address', 'suburb_town', 'state', 'postcode', 'email',
  'phone', 'other_skills', 'status'
];

$sort_dir_map = [
  'ascending' => 'ASC',
  'descending' => 'DESC'
];
$sort_by = is_string($_GET['sort_by'] ?? null) ? $_GET['sort_by'] : 'EOI_id';
if (!in_array($sort_by, $allowed_sort_fields, true)) {
  $sort_by = 'EOI_id';
}
$sort_dir = is_string($_GET['sort_dir'] ?? null) ? $_GET['sort_dir'] : 'ascending';
if (!array_key_exists($sort_dir, $sort_dir_map)) {
  $sort_dir = 'ascending';
}

$jobref_to_del_eoi = is_string($_GET['jobref_to_del_eoi'] ?? null)
  ? trim($_GET['jobref_to_del_eoi'])
  : '';

$filter_argv = [
  'jobref' => '',
  'firstname' => '',
  'lastname' => ''
];

if (
  $_SERVER['REQUEST_METHOD'] === 'GET'
  && isset($_GET['search_type'])
  && !$is_apply_selection
) {
  if ($search_type === 'wholename') {
    $filter_argv['firstname'] = is_string($_GET['firstname'] ?? null) ? $_GET['firstname'] : '';
    $filter_argv['lastname'] = is_string($_GET['lastname'] ?? null) ? $_GET['lastname'] : '';
  } else {
    // searching by jobref, firstname, or lastname
    $filter_argv[$search_type] = is_string($_GET['search_val'] ?? null) ? $_GET['search_val'] : '';
  }
}
// I have no idea what am i doing
// naive single value CRUD without the R and C but only for the eoi table
// R is already implemented for the _fetch_db() function,
// C is already implemented for the insert transaction in process_eoi.php 
function _ud_eoi($action, $q_colv=[], $q_valv=[]){
  global $connection;
  mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $query = (max(count($q_colv), count($q_valv)) <= 2) ? match ($action) {
      "d" => "DELETE FROM eoi WHERE {$q_colv[0]} = ?",
      "u" => "UPDATE eoi SET {$q_colv[0]} = ? WHERE {$q_colv[1]} =  ?"
    } : '';

  try {
    $stmt = $connection->prepare($query);
    $s = str_repeat('s', count($q_valv));
    $stmt->bind_param($s, ...$q_valv);
    $stmt->execute();
    $stmt->close();
  } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        throw $e;
  }
}

// too lazy to write general fetch with all data type (i, d, s, b)
// so just stick with s (string), its enough.
function _fetch_db($query, $q_filter=[]) {
  global $connection;
  mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

  try {
    $stmt = $connection->prepare($query);
    if (!empty($q_filter)) {
      $s = str_repeat('s', count($q_filter));
      //...$argv means passing an array as multiple args
      $stmt->bind_param($s, ...$q_filter);
    }
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
  } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        throw $e;
    } 
}

function list_eois($filter=[], $sort_by='EOI_id', $sort_dir='ASC') {
  global $allowed_sort_fields;
  if (!in_array($sort_by, $allowed_sort_fields, true)) {
    $sort_by = 'EOI_id';
  }
  if (!in_array($sort_dir, ['ASC', 'DESC'], true)) {
    $sort_dir = 'ASC';
  }
  $order = " ORDER BY {$sort_by} {$sort_dir}";

  $filter = array_map(
    fn($n) => trim((string)$n), $filter 
  );
  $filter_not_empty = !empty(
    array_filter(
      $filter, 
      fn($a) => $a !== ''
    )
  );
  $sel_query = fn($col) => "SELECT * FROM eoi WHERE {$col}{$order}";

  // instantly collapse if false checking is not checked first
  // match by true false statement so its O(n), but still, better than if spam
  return match ($filter_not_empty) {
    false => _fetch_db(
    "SELECT * FROM eoi{$order}"
    ),

    !empty($filter['firstname']) && !empty($filter['lastname']) =>
    _fetch_db(
      $sel_query("first_name LIKE ? AND last_name LIKE ?"),
      ["%{$filter['firstname']}%", "%{$filter['lastname']}%"]
    ),

    !empty($filter['firstname']) => _fetch_db(
      $sel_query("first_name LIKE ?"),
      ["%{$filter['firstname']}%"]
    ),
    !empty($filter['lastname']) => _fetch_db(
      $sel_query("last_name LIKE ?"),
      ["%{$filter['lastname']}%"]
    ),
    !empty($filter['jobref']) => _fetch_db(
      $sel_query("job_ref = ?"),
      [$filter['jobref']]
    ),
  };
}

// operation calls
if (array_all($status_to_update, fn($i) => !empty($i)))
  _ud_eoi("u", 
  ["status", "EOI_id"], 
  [$status_to_update["status"], $status_to_update["eoi_id"]]
  );

if (!empty($jobref_to_del_eoi))
  _ud_eoi("d", ["job_ref"], [$jobref_to_del_eoi]);

$eois = list_eois($filter_argv, $sort_by, $sort_dir_map[$sort_dir]);
$enc_special_chars = fn($value) 
  => htmlspecialchars(
    (string)$value,
    ENT_QUOTES, 
    'UTF-8'
  );
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <?php 
      $description = 'Admin management';   
      include_once 'includes/header.inc';

      echo disable_anim_on_(!empty($_GET)); 
    ?>
  </head>

<body>
  <?php include 'includes/nav.inc';?>
  <main class="manage-page">
    <div class="manage-shell">
    <header class="manage-heading">
      <h1 
        class="revealTriggerSlideInX" 
        style="transform: TranslateX(-100em);"
      >Manage applications >>></h1>
      <p 
        class="revealTriggerSlideInX" 
        style="transform: TranslateX(100em);"
      ><<< Welcome, <?= $enc_special_chars($_SESSION['login_username']) ?></p>
    </header>
    <section class="manage-panel" aria-labelledby="search-heading">
      <h2 id="search-heading">Search applications</h2>
    <form class="form-ctn" method="GET" action="">
      <div class="search_ctn">
        
        <!-- drop down box for query selections -->
        <label for="search_type">Search by</label>
        <select id="search_type" name="search_type"
           onchange="this.form.submit()" >
          <!-- ^- again, just *tiny* js trickery -->
          <option value="jobref" 
            <?= $search_type === 'jobref' ? 'selected' : '' ?>
          >Job Reference
          </option>
          <option value="firstname" 
            <?= $search_type === 'firstname' ? 'selected' : '' ?>
          >First Name</option>
          <option value="lastname" 
            <?= $search_type === 'lastname' ? 'selected' : '' ?>
          >Last Name</option>
          <option value="wholename" 
            <?= $search_type === 'wholename' ? 'selected' : '' ?>
          >Whole Name</option>
        </select>

        <label for="sort_by">Sort by</label>
        <select id="sort_by" name="sort_by" 
          onchange="this.form.submit()">
          <option value="EOI_id" 
            <?= $sort_by === 'EOI_id' ? 'selected' : '' ?>
          >EOI ID</option>
          <option value="job_ref" 
            <?= $sort_by === 'job_ref' ? 'selected' : '' ?>
          >Job Ref</option>
          <option value="first_name" 
            <?= $sort_by === 'first_name' ? 'selected' : '' ?>
          >First Name</option>
          <option value="last_name" 
            <?= $sort_by === 'last_name' ? 'selected' : '' ?>
          >Last Name</option>
          <option value="DoB" 
            <?= $sort_by === 'DoB' ? 'selected' : '' ?>
          >Date of Birth</option>
          <option value="sex" 
            <?= $sort_by === 'sex' ? 'selected' : '' ?>
          >Sex</option>
          <option value="street_address" 
            <?= $sort_by === 'street_address' ? 'selected' : '' ?>
          >Street Address</option>
          <option value="suburb_town" 
            <?= $sort_by === 'suburb_town' ? 'selected' : '' ?>
          >Suburb/Town</option>
          <option value="state" 
            <?= $sort_by === 'state' ? 'selected' : '' ?>
          >State</option>
          <option value="postcode" 
            <?= $sort_by === 'postcode' ? 'selected' : '' ?>
          >Postcode</option>
          <option value="email" 
            <?= $sort_by === 'email' ? 'selected' : '' ?>
          >Email</option>
          <option value="phone" 
            <?= $sort_by === 'phone' ? 'selected' : '' ?>
          >Phone</option>
          <option value="other_skills" 
            <?= $sort_by === 'other_skills' ? 'selected' : '' ?>
          >Other Skills</option>
          <option value="status" 
            <?= $sort_by === 'status' ? 'selected' : '' ?>
          >Status</option>
        </select>

        <select id="sort_dir" name="sort_dir" 
          onchange="this.form.submit()">
          <option value="ascending"
              <?= $sort_dir === 'ascending' ? 'selected' : '' ?>
          >Ascending</option>
          <option value="descending"
              <?= $sort_dir === 'descending' ? 'selected' : '' ?>
          >Descending</option>
        </select>
        <!-- search inputs-->
        <?php if ($search_type === 'wholename'): ?>
          <!-- show two search bar if wholename is selected -->
          <label for="firstname">First name</label>
          <input 
            id="firstname"
            type="search" 
            placeholder="first name..." 
            name="firstname" 
            value="<?= $enc_special_chars($filter_argv['firstname']) ?>" 
          />
          <label for="lastname">Last name</label>
          <input 
            id="lastname"
            type="search" 
            placeholder="last name..." 
            name="lastname" 
            value="<?= $enc_special_chars($filter_argv['lastname']) ?>" 
          />
        <?php else: ?>
          <!-- show only one search bar if other than wholename is selected -->
          <label for="search_val">Search</label>
          <input 
              id="search_val"
              type="search" 
              placeholder="search..." 
              name="search_val" 
              value="<?= $enc_special_chars($filter_argv[$search_type]) ?>" 
          />
        <?php endif; ?>
      </div>

      <noscript><button 
        type="submit" 
        name="update_type" 
        value="1"
      ></button>      </noscript>

      <button type="submit" class="query-button">Search</button>
    </form>
    </section>
    <section class="manage-panel manage-delete" aria-labelledby="delete-heading">
      <details class="delete-info">
        <summary>
          <h2 id="delete-heading">Delete applications <span class="delete-info-badge">i</span></h2>
        </summary>
        <p>This deletes every application with the entered job reference.</p>
      </details>
      <form class="form-ctn" method="GET" action="">
      <label for="jobref_to_del_eoi">Job reference</label>
      <input
        type="text"
        id="jobref_to_del_eoi"
        name="jobref_to_del_eoi"
        placeholder="job ref..."
        required
      />
      <button type="submit" class="query-button">Delete matching EOIs</button>
    </form>
    </section>
    <section class="manage-panel" aria-labelledby="applications-heading">
      <h2 id="applications-heading">EOIs</h2>
    <div class="eois-table-ctn" role="region" aria-labelledby="applications-heading" tabindex="0">
      <table class="eoi-table">
        <thead>
          <tr>
            <th scope="col">EOI ID</th>
            <th scope="col">Job Ref</th>
            <th scope="col">First Name</th>
            <th scope="col">Last Name</th>
            <th scope="col">Date of Birth</th>
            <th scope="col">Sex</th>
            <th scope="col">Street Address</th>
            <th scope="col">Suburb/Town</th>
            <th scope="col">State</th>
            <th scope="col">Postcode</th>
            <th scope="col">Email</th>
            <th scope="col">Phone</th>
            <th scope="col">Other Skills</th>
            <th scope="col">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($eois)): ?>
            <tr>
              <td colspan="14">No EOIs found.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($eois as $row): ?>
              <tr>
                <td><?= $enc_special_chars($row['EOI_id']) ?></td>
                <td><?= $enc_special_chars($row['job_ref']) ?></td>
                <td><?= $enc_special_chars($row['first_name']) ?></td>
                <td><?= $enc_special_chars($row['last_name']) ?></td>
                <td><?= $enc_special_chars(date('d/m/Y', strtotime($row['DoB']))) ?></td>
                <td><?= $enc_special_chars($row['sex']) ?></td>
                <td><?= $enc_special_chars($row['street_address']) ?></td>
                <td><?= $enc_special_chars($row['suburb_town']) ?></td>
                <td><?= $enc_special_chars($row['state']) ?></td>
                <td><?= $enc_special_chars($row['postcode']) ?></td>
                <td><?= $enc_special_chars($row['email']) ?></td>
                <td><?= $enc_special_chars($row['phone']) ?></td>
                <td><?= $enc_special_chars($row['other_skills'] ?? '') ?></td>
                <td><form method="GET" action=''>
                  <input 
                    type="hidden" 
                    name="status_matching_eoi_id" 
                    value="<?= $enc_special_chars($row['EOI_id']) ?>">
                  <input type="hidden" name="update_status" value="1">
                  <!-- preserve current filters  -->
                  <input 
                    type="hidden" 
                    name="search_type" 
                    value="<?= $enc_special_chars($search_type) ?>">
                  <input 
                    type="hidden" 
                    name="search_val" 
                    value="<?= $enc_special_chars(
                      $filter_argv[$search_type] ?? '') 
                    ?>">
                  <!-- preserve current sorting -->
                  <input 
                    type="hidden" 
                    name="sort_by" 
                    value="<?= $enc_special_chars($sort_by) ?>">
                  <input 
                    type="hidden" 
                    name="sort_dir" 
                    value="<?= $enc_special_chars($sort_dir) ?>">
                  <select 
                    name="status" 
                    aria-label="Status for EOI <?= $enc_special_chars($row['EOI_id']) ?>"
                    onchange="this.form.submit()">

                    <?php $status_out = $enc_special_chars($row['status']);?>
                    <option value="New"
                      <?= $status_out === 'New' ? 'selected' : '' ?>
                    >New
                    </option>
                    <option value="Current" 
                      <?= $status_out === 'Current' ? 'selected' : '' ?>
                    >Current</option>
                    <option value="Final" 
                      <?= $status_out === 'Final' ? 'selected' : '' ?>
                    >Final</option>
                  </select>
                  <!-- reather weird trick lol -->
                  <noscript><button type="submit">Save status</button></noscript>
                </form></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
    </section>
    </div>
  </main>
  <?php include_once 'includes/footer.inc';?>
  </body>
</html>
