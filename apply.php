<?php
session_start();
$errors = $_SESSION["errors"] ?? [];
$old    = $_SESSION["old"] ?? [];
unset($_SESSION["errors"], $_SESSION["old"]);

function show_error($name) {
    global $errors;
    if (isset($errors[$name])) {
        echo '<span class="field-error">' . htmlspecialchars($errors[$name]) . '</span>';
    }
}
function old($name) {
    global $old;
    $value = $old[$name] ?? "";
    echo htmlspecialchars(is_string($value) ? $value : "");
}
function keep($name, $value, $attribute = "checked") {
    global $old;
    if (in_array($value, (array)($old[$name] ?? []), true)) echo $attribute;
}
?>

<!DOCTYPE html>

<html lang="en">
<head>
  <?php
    $description = "COS10026 Web Technology Project - Let us know your potential!";
    include_once "includes/header.inc";
    include_once "settings.php";

    echo disable_anim_on_($errors);
  ?>

</head>
<body id="top">

    <header>
      <?php include_once 'includes/nav.inc' ?>
    </header>
    
    <div class = "bg-overlay">
        <!-- 1 Embedded CSS -->
        <style>
            .bg-overlay h1 {
                text-align: center;
                font-size: clamp(2rem, 7vw, 4.5rem);
                text-wrap: balance;
                font-weight: 600;
                color: var(--ef-yellow-light);
            }
        </style>
        <!-- 1 Inline CSS-->
        <section style="
        width: 100%;
        padding: clamp(3rem, 10vw, 8rem) 2rem;">
        <h1>Job Application Form</h1>
        </section>
    </div>  

    <main>
            <!-- All validation moved to process_eoi.php -->
            <form 
              class="revealTriggerSlideInY" 
              action="process_eoi.php" method="post" novalidate>
            <?php show_error("database"); ?>

            <div class="form-group">
                <label for="jobref">Job Reference Number:</label>
                <input type="text" id="jobref" name="jobref" value="<?php old('jobref'); ?>" placeholder="5 letters or numbers, e.g. AB123">
                <?php show_error("jobref"); ?>
            </div>
 
            <div class="form-group">
                <label for="firstname">First Name:</label>
                <input type="text" id="firstname" name="firstname" value="<?php old('firstname'); ?>" placeholder="Up to 20 letters">
                <?php show_error("firstname"); ?>
            </div>
 
            <div class="form-group">
                <label for="lastname">Last Name:</label>
                <input type="text" id="lastname" name="lastname" value="<?php old('lastname'); ?>" placeholder="Up to 20 letters">
                <?php show_error("lastname"); ?>
            </div>
 
            <div class="form-group">
                <label for="dob">Date of Birth:</label>
                <input type="text" id="dob" name="dob" value="<?php old('dob'); ?>" placeholder="dd/mm/yyyy">               
                <?php show_error("dob"); ?>
            </div>
 
            <fieldset>
                <legend>Gender</legend>
                <label><input type="radio" name="gender" value="male" <?php keep("gender", "male"); ?>> Male</label>
                <label><input type="radio" name="gender" value="female" <?php keep("gender", "female"); ?>> Female</label>
                <label><input type="radio" name="gender" value="other" <?php keep("gender", "other"); ?>> Other</label>
                <?php show_error("gender"); ?>       
            </fieldset>
 
            <div class="form-group">
                <label for="street">Street Address:</label>
                <input type="text" id="street" name="street" value="<?php old('street'); ?>" placeholder="Up to 40 characters">
                <?php show_error("street"); ?>
            </div>
 
            <div class="form-group">
                <label for="suburb">Suburb / Town:</label>
                <input type="text" id="suburb" name="suburb"value="<?php old('suburb'); ?>" placeholder="Up to 40 characters">
                <?php show_error("suburb"); ?>
            </div>
 
            <div class="form-group">
                <label for="state">State:</label>
                <select id="state" name="state">
                    <option value="">Please Select</option>
                    <option value="VIC" <?php keep("state", "VIC", "selected"); ?>>VIC</option>    
                    <option value="NSW" <?php keep("state", "NSW", "selected"); ?>>NSW</option>
                    <option value="QLD" <?php keep("state", "QLD", "selected"); ?>>QLD</option>
                    <option value="NT" <?php keep("state", "NT", "selected"); ?>>NT</option>
                    <option value="WA" <?php keep("state", "WA", "selected"); ?>>WA</option>
                    <option value="SA" <?php keep("state", "SA", "selected"); ?>>SA</option>
                    <option value="TAS" <?php keep("state", "TAS", "selected"); ?>>TAS</option>
                    <option value="ACT" <?php keep("state", "ACT", "selected"); ?>>ACT</option>
                </select>
                <?php show_error("state"); ?>
            </div>
 
            <div class="form-group">
                <label for="postcode">Postcode:</label>
                <input type="text" id="postcode" name="postcode" inputmode="numeric" value="<?php old('postcode'); ?>" placeholder="4 digits, e.g. 3122">
                <?php show_error("postcode"); ?>
            </div>
 
            <div class="form-group">
                <label for="email">Email Address:</label>
                <input type="text" id="email" name="email" inputmode="email" value="<?php old('email'); ?>" placeholder="name@example.com">
                <?php show_error("email"); ?>
            </div>
 
            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="text" id="phone" name="phone" inputmode="numeric" value="<?php old('phone'); ?>" placeholder="8 to 12 digits, no spaces">
                <?php show_error("phone"); ?>
            </div>
 
            <fieldset>
                <legend>Skill List</legend>
                <label><input type="checkbox" name="skills[]" value="1" <?php keep("skills", "1"); ?>> Software</label>
                <label><input type="checkbox" name="skills[]" value="2" <?php keep("skills", "2"); ?>> Hardware</label>
                <label><input type="checkbox" name="skills[]" value="3" <?php keep("skills", "3"); ?>> AI</label>
                <label><input type="checkbox" name="skills[]" value="4" <?php keep("skills", "4"); ?>> Multilingual</label>
                <label><input type="checkbox" name="skills[]" value="5" <?php keep("skills", "5"); ?>> Managing</label>
                <?php show_error("skills"); ?>
            </fieldset>
 
            <div class="form-group">
                <label for="otherskills">Other Skills:</label>
                <textarea id="otherskills" name="otherskills" rows="4"><?php old("otherskills"); ?></textarea>
                <?php show_error("otherskills"); ?>
            </div>
 
            <div class="button-group">
                <input type="submit" value="Apply">
                <input type="reset" value="Reset">
            </div>
 
        </form>    
        </main>

    <!-- To top button -->
    <a href="#top" class="to-top-button styled-submit">↑</a>

    <!-- Footer -->
    <?php 
        include 'includes/footer.inc'
    ?> 

</body>
</html>
