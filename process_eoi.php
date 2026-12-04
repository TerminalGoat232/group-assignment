<?php
// Block direct URL access
$expected = ["jobref", "firstname", "lastname", "dob", "street", "suburb",
             "state", "postcode", "email", "phone", "otherskills"];

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: apply.php");
    exit();
}
foreach ($expected as $field) {
    if (!isset($_POST[$field])) {
        header("Location: apply.php");
        exit();
    }
}

session_start();
// ---- SANITISE -----
function clean_input($value) {
    if (!is_string($value)) {
        return "";
    }
    return stripslashes(trim($value));
}
 
// Escape HTML whenever user data is printed on a page
function escape($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

$jobref      = clean_input($_POST["jobref"]);
$firstname   = clean_input($_POST["firstname"]);
$lastname    = clean_input($_POST["lastname"]);
$dob         = clean_input($_POST["dob"]);
$gender      = clean_input($_POST["gender"] ?? "");
$street      = clean_input($_POST["street"]);
$suburb      = clean_input($_POST["suburb"]);
$state       = clean_input($_POST["state"]);
$postcode    = clean_input($_POST["postcode"]);
$email       = clean_input($_POST["email"]);
$phone       = clean_input($_POST["phone"]);
$otherskills = clean_input($_POST["otherskills"]);

$skills = $_POST["skills"] ?? [];
if (!is_array($skills)) {
    $skills = [];
}

// map each skill to a number, remove duplicates, and indexing
$skills_id = array_values(
  array_unique(
    array_map("intval", $skills)
  )
);

// ---- VALIDATE ----
$errors = [];
 
if (!preg_match('/^[A-Za-z0-9]{5}$/', $jobref)) {
    $errors["jobref"] = "Job reference number must be exactly 5 letters or numbers.";
}
if (!preg_match('/^[A-Za-z ]{1,20}$/', $firstname)) {
    $errors["firstname"] = "First name is required: letters and spaces only, up to 20 characters.";
}
if (!preg_match('/^[A-Za-z ]{1,20}$/', $lastname)) {
    $errors["lastname"] = "Last name is required: letters and spaces only, up to 20 characters.";
}
 
$dob_sql = "";
if (preg_match('#^(\d{2})/(\d{2})/(\d{4})$#', $dob, $parts)
        && checkdate((int)$parts[2], (int)$parts[1], (int)$parts[3])) {
    $dob_sql = "$parts[3]-$parts[2]-$parts[1]";   // yyyy-mm-dd for MySQL
}

$min_age = 15;
$max_age = 80;

$latest_dob   = date("Y-m-d", strtotime("-$min_age years"));
// born after this date means the person has not yet turned $max_age + 1
$earliest_dob = date("Y-m-d", strtotime("-" . ($max_age + 1) . " years +1 day"));

if ($dob_sql === "" || $dob_sql < $earliest_dob || $dob_sql > $latest_dob) {
    $errors["dob"] = "Enter a real date of birth (dd/mm/yyyy). Applicants must be aged $min_age to $max_age.";
}
 
if (!in_array($gender, ["male", "female", "other"], true)) {
    $errors["gender"] = "Please select a gender.";
}
if ($street === "" || mb_strlen($street) > 40) {
    $errors["street"] = "Street address is required (up to 40 characters).";
}
if ($suburb === "" || mb_strlen($suburb) > 40) {
    $errors["suburb"] = "Suburb or town is required (up to 40 characters).";
}
if (!in_array($state, ["VIC", "NSW", "QLD", "NT", "WA", "SA", "TAS", "ACT"], true)) {
    $errors["state"] = "Please choose a state.";
}
if (!preg_match('/^[0-9]{4}$/', $postcode)) {
    $errors["postcode"] = "Postcode must be exactly 4 digits.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    $errors["email"] = "Enter a valid email address (up to 100 characters).";
}
if (!preg_match('/^[0-9]{8,12}$/', $phone)) {
    $errors["phone"] = "Phone number must be 8 to 12 digits, with no spaces or symbols.";
}
if (mb_strlen($otherskills) > 1000) {
    $errors["otherskills"] = "Other skills must be 1000 characters or fewer.";
}

// Match the casing used by the jobs and sex ENUM reference values
$jobref = strtoupper($jobref);
$gender = ucfirst($gender);

// ---- SAVE TO DATABASE ----
$eoi_id = null;
 
if (empty($errors)) {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try {
        require_once "settings.php";

        // create the eoi table if it does not already exist
        mysqli_query($connection, "CREATE TABLE IF NOT EXISTS eoi (
            EOI_id INT UNSIGNED AUTO_INCREMENT NOT NULL,
            job_ref VARCHAR(5) NOT NULL,
            first_name VARCHAR(40) NOT NULL,
            last_name VARCHAR(40) NOT NULL,
            DoB DATE NOT NULL,
            sex ENUM('Male','Female','Other') NOT NULL,
            street_address VARCHAR(40) NOT NULL,
            suburb_town VARCHAR(40) NOT NULL,
            state ENUM('VIC','NSW','QLD','NT','WA','SA','TAS','ACT') NOT NULL,
            postcode CHAR(4) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            phone VARCHAR(12) NOT NULL,
            other_skills TEXT NULL,
            status ENUM('New','Current','Final') NOT NULL DEFAULT 'New',
            PRIMARY KEY (EOI_id),
            CONSTRAINT FK_eoi_job
              FOREIGN KEY (job_ref) REFERENCES jobs (job_ref)
              ON UPDATE CASCADE
              ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // The eoi can't reference a job that does not exist
        $stmt = mysqli_prepare($connection, "SELECT 1 FROM jobs WHERE job_ref = ?");
        mysqli_stmt_bind_param($stmt, "s", $jobref);
        mysqli_stmt_execute($stmt);
        $job_exists = mysqli_stmt_get_result($stmt)->num_rows > 0;
        mysqli_stmt_close($stmt);

        if (!$job_exists) {
            $errors["jobref"] = "Job reference not found. Please check the current job listings.";
        } else {
            // Ignore skill_ids that are not in the skills table
            $valid_skills = [];
            $result = mysqli_query($connection, "SELECT skill_id FROM skills");
            while ($skill = mysqli_fetch_assoc($result)) 
                $valid_skills[] = (int) $skill["skill_id"];
            
            mysqli_free_result($result);
            $skills_id = array_values(
              array_intersect(
                $skills_id, 
                $valid_skills
              )
            );

            $connection->begin_transaction();
            try {
                // Prepared statement protects against SQL injection
                $stmt = mysqli_prepare($connection, "INSERT INTO eoi
                        (job_ref, first_name, last_name, DoB, sex, street_address, suburb_town,
                         state, postcode, email, phone, other_skills)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssssssssssss",
                  $jobref, $firstname, $lastname, 
                  $dob_sql, $gender, $street, $suburb,
                  $state, $postcode, $email, 
                  $phone, $otherskills
                );
                mysqli_stmt_execute($stmt);
                $eoi_id = mysqli_insert_id($connection);
                mysqli_stmt_close($stmt);

                if (!empty($skills_id)) {
                    $stmt = mysqli_prepare($connection, "INSERT INTO eoi_skills_junc (EOI_id, skill_id) VALUES (?, ?)");
                    foreach ($skills_id as $skill_id) {
                        mysqli_stmt_bind_param($stmt, "ii", $eoi_id, $skill_id);
                        mysqli_stmt_execute($stmt);
                    }
                    mysqli_stmt_close($stmt);
                }

                $connection->commit();
            } catch (mysqli_sql_exception $e) {
                $connection->rollback();
                throw $e;
            }
        }

        mysqli_close($connection);

    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        if ((int)$e->getCode() === 1062) {
            $errors["email"] = "An EOI has already been submitted with this email address.";
        } else {
            $errors["database"] = "Sorry, your application could not be saved. Please try again later.";
        }
    }
}
if (!empty($errors)) {
    $_SESSION["errors"] = $errors;
    $_SESSION["old"] = $_POST;
    header("Location: apply.php");
    exit();
}
?><!DOCTYPE html>
<html lang="en">
<head>
  <?php
    $description = "COS10026 Web Technology Project - Application result";
    include_once "includes/header.inc";
    ?>
    <link rel="stylesheet" href="css/apply.css">
</head>
<body id="top">
 
    <header>
      <?php include_once "includes/nav.inc"; ?>
      <style>
        .inform-ctn {
          display: grid;
          margin: auto;
          justify-content: center;  
        }
      </style>
    </header>
 
    <main>
        <div class="inform-ctn">
            <div class="confirm-card">
                <div class="confirm-icon" aria-hidden="true">✓</div>
                <h1>Application Received</h1>
                <p>Thank you, <?php echo escape($firstname); ?>.</p>
                <p>Your EOI number is <strong><?php echo $eoi_id; ?></strong>.</p>
            </div>
        </div>
    </main>
 
    <?php include "includes/footer.inc"; ?>
 
</body>
</html>
