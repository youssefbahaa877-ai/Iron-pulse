<?php // start of PHP code
require 'config.php'; // load the connection and escape functions

function clean($key) { // read one form field safely
    $value = $_POST[$key] ?? ''; // empty text if the field is missing
    return is_string($value) ? trim($value) : ''; // reject arrays and remove outer spaces
} // end of clean

function validate($name, $email, $phone, $message) { // server-side checks
    $errors = []; // list of problems
    if (!preg_match("/^[\p{L} .'-]{3,60}$/u", $name)) { $errors[] = 'Enter 3-60 letters for your name.'; } // name rule
    if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Enter a valid email.'; } // email rule
    if (!preg_match('/^01[0125][0-9]{8}$/', $phone)) { $errors[] = 'Enter a valid Egyptian mobile number.'; } // phone rule
    if (!preg_match('/^[^<>]{0,500}$/u', $message)) { $errors[] = 'Message: 500 characters maximum, without < or >.'; } // message rule
    return $errors; // empty list means all good
} // end of validate

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { // page opened directly, not by the form
    header('Location: contact.html'); // send the visitor to the form
    exit; // stop here
} // end of check

$name = clean('name'); // full name
$email = clean('email'); // email
$phone = clean('phone'); // phone
$message = clean('message'); // optional message
$plan = filter_var(clean('plan'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 3]]); // plan must be 1, 2 or 3
$errors = validate($name, $email, $phone, $message); // invoke the validator
if ($plan === false) { $errors[] = 'Choose a plan.'; } // bad plan value

if (!$errors) { // only save valid data
    try { // database work may fail
        $conn = db_connect(); // open the connection
        $stmt = $conn->prepare('INSERT INTO members (full_name, email, phone, plan_id, message) VALUES (?, ?, ?, ?, ?)'); // placeholders stop SQL injection
        $stmt->bind_param('sssis', $name, $email, $phone, $plan, $message); // s = string, i = integer
        $stmt->execute(); // run the insert
    } catch (mysqli_sql_exception $ex) { // handle database errors
        $errors[] = $ex->getCode() === 1062 ? 'This email is already registered.' : 'Database error. Please try again later.'; // 1062 = duplicate
    } // end of try
} // end of save
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en"> <!-- XHTML root -->
<head> <!-- page settings -->
  <meta charset="UTF-8" /> <!-- text encoding -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0" /> <!-- mobile sizing -->
  <title>Sign-up result | IronPulse Gym</title> <!-- tab title -->
  <link rel="stylesheet" href="style.css" /> <!-- same design as the site -->
</head> <!-- end of settings -->
<body> <!-- visible page -->
  <section><div class="container"><div class="form-box"> <!-- centred panel -->
    <?php if (!$errors): ?> <!-- success case -->
      <h2>Thank you, <?= e($name) ?>!</h2> <!-- escaped name -->
      <p>Your request was saved. We will contact you within one day.</p> <!-- success message -->
    <?php else: ?> <!-- error case -->
      <h2>Please fix the following</h2> <!-- error title -->
      <ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul> <!-- one item per error -->
    <?php endif; ?> <!-- end of choice -->
    <p class="mt"><a class="btn" href="contact.html">Back to the form</a></p> <!-- return link -->
  </div></div></section> <!-- close the panel -->
</body> <!-- end of page -->
</html> <!-- end of document -->
