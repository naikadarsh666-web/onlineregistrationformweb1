<?php
function clean_input($value) {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$required = ["fullName", "dob", "gender", "email", "phone", "address", "course", "qualification", "institution", "percentage"];
foreach ($required as $field) {
    if (!isset($_POST[$field]) || trim($_POST[$field]) === "") {
        http_response_code(400);
        exit("Please complete all required fields and submit the form again.");
    }
}

$name = clean_input($_POST["fullName"]);
$dob = clean_input($_POST["dob"]);
$gender = clean_input($_POST["gender"]);
$email = clean_input($_POST["email"]);
$phone = clean_input($_POST["phone"]);
$address = clean_input($_POST["address"]);
$course = clean_input($_POST["course"]);
$qualification = clean_input($_POST["qualification"]);
$institution = clean_input($_POST["institution"]);
$percentage = clean_input($_POST["percentage"]);
$message = clean_input($_POST["message"] ?? "");

if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit("Please enter a valid email address.");
}
if (!preg_match('/^[0-9]{10}$/', $_POST["phone"])) {
    http_response_code(400);
    exit("Please enter a valid 10-digit mobile number.");
}
if (!isset($_POST["declaration"])) {
    http_response_code(400);
    exit("Please confirm the declaration before submitting.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application Submitted</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="header"><div class="logo">SR<span>.</span></div><div class="header-label">STUDENT REGISTRATION PORTAL</div></header>
  <main class="container result-container">
    <div class="success-mark">✓</div>
    <p class="eyebrow">SUBMISSION COMPLETE</p>
    <h1>Application <span>Received!</span></h1>
    <p class="success-text">Thank you, <strong><?php echo $name; ?></strong>. Your registration details have been submitted successfully and are displayed below.</p>
    <section class="result-card">
      <div class="result-heading"><h2>Application Summary</h2><span class="status">Submitted</span></div>
      <div class="data-table">
        <div><span>Full Name</span><strong><?php echo $name; ?></strong></div>
        <div><span>Date of Birth</span><strong><?php echo $dob; ?></strong></div>
        <div><span>Gender</span><strong><?php echo $gender; ?></strong></div>
        <div><span>Email Address</span><strong><?php echo $email; ?></strong></div>
        <div><span>Mobile Number</span><strong><?php echo $phone; ?></strong></div>
        <div><span>Address</span><strong><?php echo $address; ?></strong></div>
        <div><span>Course</span><strong><?php echo $course; ?></strong></div>
        <div><span>Previous Qualification</span><strong><?php echo $qualification; ?></strong></div>
        <div><span>Previous Institution</span><strong><?php echo $institution; ?></strong></div>
        <div><span>Percentage / CGPA</span><strong><?php echo $percentage; ?></strong></div>
        <div><span>Additional Note</span><strong><?php echo $message !== "" ? nl2br($message) : "Not provided"; ?></strong></div>
      </div>
    </section>
    <div class="form-actions centered">
      <a class="btn light" href="index.php">Back to Form</a>
      <button class="btn primary" onclick="window.print()">Print Application</button>
    </div>
  </main>
  <footer>© 2026 Student Registration Portal · Application Confirmation</footer>
</body>
</html>
