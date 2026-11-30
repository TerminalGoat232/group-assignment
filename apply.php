<!DOCTYPE html>
<html lang="en">
<head>
  <?php
    $description = "COS10026 Web Technology Project - Let us know your potential!";
    include_once "includes/header.inc"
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
            <!-- All validation moved to process_eoi.php --!>
            <form action="process_eoi.php" method="post" novalidate>

            <div class="form-group">
                <label for="jobref">Job Reference Number:</label>
                <input type="text" id="jobref" name="jobref" placeholder="5 letters or numbers, e.g. AB123">
            </div>
 
            <div class="form-group">
                <label for="firstname">First Name:</label>
                <input type="text" id="firstname" name="firstname" placeholder="Up to 20 letters">
            </div>
 
            <div class="form-group">
                <label for="lastname">Last Name:</label>
                <input type="text" id="lastname" name="lastname" placeholder="Up to 20 letters">
            </div>
 
            <div class="form-group">
                <label for="dob">Date of Birth:</label>
                <input type="text" id="dob" name="dob" placeholder="dd/mm/yyyy">
            </div>
 
            <fieldset>
                <legend>Gender</legend>
                <label><input type="radio" name="gender" value="male"> Male</label>
                <label><input type="radio" name="gender" value="female"> Female</label>
                <label><input type="radio" name="gender" value="other"> Other</label>
            </fieldset>
 
            <div class="form-group">
                <label for="street">Street Address:</label>
                <input type="text" id="street" name="street" placeholder="Up to 40 characters">
            </div>
 
            <div class="form-group">
                <label for="suburb">Suburb / Town:</label>
                <input type="text" id="suburb" name="suburb" placeholder="Up to 40 characters">
            </div>
 
            <div class="form-group">
                <label for="state">State:</label>
                <select id="state" name="state">
                    <option value="">Please Select</option>
                    <option value="VIC">VIC</option>
                    <option value="NSW">NSW</option>
                    <option value="QLD">QLD</option>
                    <option value="NT">NT</option>
                    <option value="WA">WA</option>
                    <option value="SA">SA</option>
                    <option value="TAS">TAS</option>
                    <option value="ACT">ACT</option>
                </select>
            </div>
 
            <div class="form-group">
                <label for="postcode">Postcode:</label>
                <input type="text" id="postcode" name="postcode" inputmode="numeric" placeholder="4 digits, e.g. 3122">
            </div>
 
            <div class="form-group">
                <label for="email">Email Address:</label>
                <input type="text" id="email" name="email" inputmode="email" placeholder="name@example.com">
            </div>
 
            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="text" id="phone" name="phone" inputmode="numeric" placeholder="8 to 12 digits, no spaces">
            </div>
 
            <fieldset>
                <legend>Skill List</legend>
                <label><input type="checkbox" name="skills[]" value="Software"> Software</label>
                <label><input type="checkbox" name="skills[]" value="Hardware"> Hardware</label>
                <label><input type="checkbox" name="skills[]" value="AI"> AI</label>
                <label><input type="checkbox" name="skills[]" value="Multilingual"> Multilingual</label>
                <label><input type="checkbox" name="skills[]" value="Managing"> Managing</label>
            </fieldset>
 
            <div class="form-group">
                <label for="otherskills">Other Skills:</label>
                <textarea id="otherskills" name="otherskills" rows="4"></textarea>
            </div>
 
            <div class="button-group">
                <input type="submit" value="Apply">
                <input type="reset" value="Reset">
            </div>
 
        </form>    </main>

    <!-- To top button -->
    <a href="#top" class="to-top-button styled-submit">↑</a>

    <!-- Footer -->
    <?php 
        include 'includes/footer.inc'
    ?> 

</body>
</html>
