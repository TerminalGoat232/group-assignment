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

// Keep only the values that exist on the form
$allowed_skills = ["Software", "Hardware", "AI", "Multilingual", "Managing"];
$skills_text = implode(", ", array_intersect($allowed_skills, $skills));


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
$max_age = 60;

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

// ---- SAVE TO DATABASE ----
$eoi_id = null;
 
if (empty($errors)) {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try {
        require_once "settings.php";

        // Prepared statement protects against SQL injection
        $stmt = mysqli_prepare($connection, "INSERT INTO eoi
                (job_ref, first_name, last_name, DoB, sex, street_address, suburb_town,
                 state, postcode, email, phone, other_skills)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssssssssssss",
                $jobref, $firstname, $lastname, $dob_sql, $gender, $street, $suburb,
                $state, $postcode, $email, $phone, $otherskills);
        mysqli_stmt_execute($stmt);

        $eoi_id = mysqli_insert_id($connection);

        $stmt2 = mysqli_prepare($connection, "INSERT INTO eoi_skills_junc (EOI_id, skill_id) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt2, "ii", $eoi_id, $skills_id);
        foreach ($skills_id as $skill_id) {
            mysqli_stmt_execute($stmt2);
        }
 
        mysqli_stmt_close($stmt);
        mysqli_stmt_close($stmt2);
        mysqli_close($connection);

    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        $errors["database"] = "Sorry, your application could not be saved. Please try again later.";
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
</head>
<body id="top">
 
    <header>
      <?php include_once "includes/nav.inc"; ?>
    </header>
 
    <main>
        <h1>Application Received</h1>
        <p>Thank you, <?php echo escape($firstname); ?>.</p>
        <p>Your EOInumber is <strong><?php echo $eoi_id; ?></strong>.</p>
    </main>
 
    <?php include "includes/footer.inc"; ?>
 
</body>
</html>
